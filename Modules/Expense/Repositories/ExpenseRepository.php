<?php

namespace Modules\Expense\Repositories;

use App\Jobs\SendBulkEmailJob;
use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use Modules\Contract\Models\Company;
use Modules\Contract\Models\ContractServiceProduct;
use Modules\Expense\Exports\CollectionExport;
use Modules\Expense\Exports\CollectionGrandTotalExport;
use Modules\Expense\Exports\CollectionServiceFeeExport;
use Modules\Expense\Exports\CollectionSummaryExport;
use Modules\Expense\Exports\CollectionTotalInvoiceExport;
use Modules\Expense\Exports\ExpenseExport;
use Modules\Expense\Exports\InvoiceGeneralExport;
use Modules\Expense\Exports\PettyCashMovementExport;
use Modules\Expense\Models\CurrencyExchangeRate;
use Modules\Expense\Models\Expense;
use Modules\Expense\Models\OperationType;
use Modules\Payment\Dtos\PaymentDto;
use Modules\Product\Models\Category;

/**
 * Class Repository
 */
class ExpenseRepository extends BaseRepository
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    /**
     * @var array
     */
    protected $fieldSearchable = [];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model(): string
    {
        return Expense::class;
    }

    /**
     * Create
     */
    public function createEntity($input)
    {
        $dateCurrent = Carbon::now();
        $config = Configuration::query()->first();
        $iva_country = 0.16;

        if (!empty($config)) {
            $iva_country = $config->iva_country;
        }

        fetchUsdRate();

        $rate = CurrencyExchangeRate::where('base_currency', 'USD')
            ->where('target_currency', 'MXN')
            ->latest('date')
            ->first();

        $input['amount_money_target_currency'] = $input['amount_money'] / $rate->rate; // MXN to USD

        $input['iva_base_currency'] = $input['amount_money'] * $iva_country;
        $input['iva_target_currency'] = $input['amount_money_target_currency'] * $iva_country;

        $input['total_base_currency'] = $input['iva_base_currency'] + $input['amount_money'];
        $input['total_target_currency'] = $input['iva_target_currency'] + $input['amount_money_target_currency'];

        $input['fee_base_currency'] = ($input['percent'] * $input['total_base_currency']) / 100;
        $input['fee_target_currency'] = ($input['percent'] * $input['total_target_currency']) / 100;

        $input['currency_exchange_rates_id'] = $rate->id;

        $input['price_with_vat'] = $input['amount_money'] + $input['iva_base_currency'];
        $input['price_with_vat_and_fee'] = $input['price_with_vat'] + $input['fee_base_currency'];

        if (empty($input['date_created'])) {
            $input['date_created'] = $dateCurrent->toDateTimeString();
        }

        return $this->model()::create($input);
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $row = $this->model()::find($id);

        if ($input['amount_money'] != $row->amount_money || $input['percent'] != $row->percent) {
            $config = Configuration::query()->first();
            $iva_country = 0.16;

            if (!empty($config)) {
                $iva_country = $config->iva_country;
            }

            fetchUsdRate();

            $rate = CurrencyExchangeRate::where('base_currency', 'USD')
                ->where('target_currency', 'MXN')
                ->latest('date')
                ->first();

            $input['amount_money_target_currency'] = $input['amount_money'] / $rate->rate; // MXN to USD

            $input['iva_base_currency'] = $input['amount_money'] * $iva_country;
            $input['iva_target_currency'] = $input['amount_money_target_currency'] * $iva_country;

            $input['total_base_currency'] = $input['iva_base_currency'] + $input['amount_money'];
            $input['total_target_currency'] = $input['iva_target_currency'] + $input['amount_money_target_currency'];

            $input['fee_base_currency'] = ($input['percent'] * $input['total_base_currency']) / 100;
            $input['fee_target_currency'] = ($input['percent'] * $input['total_target_currency']) / 100;

            $input['currency_exchange_rates_id'] = $rate->id;

            $input['price_with_vat'] = $input['amount_money'] + $input['iva_base_currency'];
            $input['price_with_vat_and_fee'] = $input['price_with_vat'] + $input['fee_base_currency'];
        }

        $row->fill($input);
        $row->save();
        return $row;
    }

    /**
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @param int $contractId
     * @return mixed
     */
    public function filter(array $filter = [], string $orderBy = 'created_at', string $direction = 'ASC', int $paginate = 10, int $contractId = 0)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction, $contractId);

        return $query->paginate($paginate);
    }

    public function queryBuild($filter, $orderBy, $direction, $contractId)
    {
        $query = Expense::query()->select('expenses.*')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->leftJoin('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id');

        if ($contractId > 0) {
            $query->where('expenses.contracts_id', $contractId);
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where('expenses.folio', 'like', "%$val_search%")
                ->orWhere('products.name', 'like', "%$val_search%")
                ->orWhere('products.description', 'like', "%$val_search%")
                ->orWhere('products.number', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);

            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function orderQueryBy($orderBy): string
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'date_created':
                $name = 'expenses.date_created';
                break;
            default:
                break;
        }

        return $name;
    }

    public function indexSearch($search, $contracts_id): LengthAwarePaginator
    {
        $query = Expense::query()->select('expenses.*')
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'expenses.contracts_id');

        if (isset($contracts_id) && is_numeric($contracts_id) && $contracts_id > 0) {
            $query->where('expenses.contracts_id', '=', $contracts_id);
        }

        if (!empty($search)) {
            $search = urldecode($search);
            $search = trim($search);

            $query->where(function ($q) use ($search) {
                $q->where('contracts.folio', 'like', "%$search%")
                    ->orWhere('products.name', 'like', "%$search%")
                    ->orWhere('products.description', 'like', "%$search%")
                    ->orWhere('products.number', 'like', "%$search%")
                    ->orWhere('expenses.folio', 'like', "%$search%");
            });
        }

        return $query->paginate(50);
    }

    public function exportExcelExpense($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10, $operation_type_id): string
    {
        existFieldInFilter('companies_id', $filter, $val_companies_id);
        existFieldInFilter('categorys_id', $filter, $val_categorys_id);

        $company = Company::query()->where('companies.id', '=', $val_companies_id)->first();
        $category = Category::query()->where('id', '=', $val_categorys_id)->first();

        $row = OperationType::query()->where('key', '=', $operation_type_id)->first();
        $name = 'GASTO' . '-' . Carbon::now()->format('d-m-Y H.i.s');
        $url = 'temporaryFiles/' . $name . '.xlsx';

        $exist_view_design = existFieldInFilter('view_design', $filter, $val_view_design);

        if ($exist_view_design) {
            if ($val_view_design == 'TOTAL_INVOICE_COLLECTION') {
                $name = 'COBRO' . '-FACTURA TOTAL-' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionSummary($filter, $orderBy, $direction);

                (new CollectionSummaryExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'TABLE_COLLECTION') {
                $name = 'COBRO' . '-TABLA-' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionList($filter, $orderBy, $direction);

                (new CollectionExport($query))->store($url, 'public');

            }

            if ($val_view_design == 'SERVICE_FEE_COLLECTION') {
                $name = 'COBRO' . '-SERVICE FEE ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionServiceFee($filter, $orderBy, $direction);

                (new CollectionServiceFeeExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'GRAND_TOTAL') {
                $name = 'TOTALIDAD FACTURAS-GRAN TOTAL-' . ($company->name ?? '') . ' ' . ($category->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionGrandTotal($filter, $orderBy, $direction);

                (new CollectionGrandTotalExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'TOTAL_INVOICE') {
                $name = 'TOTALIDAD FACTURAS-FACTURA TOTAL-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionTotalInvoice($filter, $orderBy, $direction);

                (new CollectionTotalInvoiceExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'SERVICE_FEE') {
                $name = 'TOTALIDAD FACTURAS-SERVICE FEE-' . ($company->name ?? '') . ' ' . ($category->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionTotalInvoice($filter, $orderBy, $direction);

                (new CollectionTotalInvoiceExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'PETTY_CASH_MOVEMENT') {
                $name = 'MOVIMIENTO CAJA CHICA Y CONTROL DE PAGOS ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionList($filter, $orderBy, $direction);

                (new ExpenseExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'PETTY_CASH_MOVEMENT_BY_COMPANY') {
                $name = 'MOVIMIENTO CAJA CHICA Y CONTROL DE PAGOS POR EMPRESA-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryCollectionList($filter, $orderBy, $direction);

                (new PettyCashMovementExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'INVOICE_GENERAL') {
                $name = 'INVOICE GENERAL-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryInvoiceGeneral($filter, $orderBy, $direction);

                (new InvoiceGeneralExport($query))->store($url, 'public');
            }
        }

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'ExpenseExport']);

        return Storage::disk('public')->url($url);
    }

    public function queryCollectionSummary($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->join('currency_exchange_rates', 'currency_exchange_rates.id', '=', 'expenses.currency_exchange_rates_id')
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->selectRaw('
        products.name as service_name,
        MAX(currency_exchange_rates.date) as currency_date,
        MAX(currency_exchange_rates.rate) as currency_rate,
        AVG(currency_exchange_rates.rate) as average_currency_rate,
        DATE(FROM_UNIXTIME(AVG(UNIX_TIMESTAMP(currency_exchange_rates.date)))) as average_currency_date,
        SUM(expenses.amount_money) as amount_money,
        SUM(expenses.amount_money_target_currency) as amount_money_target_currency,
        SUM(expenses.iva_base_currency) as iva_base_currency,
        SUM(expenses.iva_target_currency) as iva_target_currency,
        SUM(expenses.total_base_currency) as total_base_currency,
        SUM(expenses.total_target_currency) as total_target_currency,
        MAX(expenses.date_created) as latest_date_created,
        MAX(expenses.id) as latest_id
    ')
            ->groupBy('expenses.products_id', 'products.name')
            ->orderBy('latest_date_created', 'desc')
            ->orderBy('latest_id', 'desc');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('products.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);

            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }

    public function queryCollectionList($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->leftJoin('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('branch_offices', 'branch_offices.id', '=', 'expenses.branch_offices_id')
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('providers', 'providers.id', '=', 'expenses.providers_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->select(['expenses.folio as expense_folio', 'products.name as product_name', 'products.description as product_description', 'operation_type.name as operation_type_name',
                'expenses.date_created as expense_date', 'expenses.amount_money as expense_amount', 'expenses.percent as expense_percent', 'contracts.folio as contract_folio',
                'providers.reason_social as provider_name', 'branch_offices.name as branch_offices_name', 'properties.name as property_name', 'expenses.iva_base_currency as iva_base_currency',
                'expenses.total_base_currency as total_base_currency', 'companies.name as company_name', 'properties.address as property_address', 'expenses.fee_base_currency as fee_base_currency']);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('operation_type.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function queryCollectionServiceFee($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->selectRaw('
        products.name as service_name,
        AVG(expenses.percent) as service_percent,
        SUM(expenses.fee_base_currency) as fee_base_currency,
        SUM(expenses.fee_target_currency) as fee_target_currency,
        MAX(expenses.date_created) as latest_date_created,
        MAX(expenses.id) as latest_id
    ')->groupBy('expenses.products_id', 'products.name')
            ->orderBy('latest_date_created', 'desc')
            ->orderBy('latest_id', 'desc');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('products.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }

    public function queryCollectionGrandTotal($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->select(['products.name as product_name', 'products.description as product_description',
                'expenses.date_created as expense_date', 'expenses.amount_money as expense_amount', 'contracts.folio as contract_folio',
                'properties.name as property_name', 'expenses.iva_base_currency', 'expenses.fee_base_currency',
                'expenses.percent as expense_percent', 'expenses.fee_base_currency', 'expenses.total_base_currency as total_base_currency',
                'categorys.name as category_name', 'companies.name as company_name'])
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->orderBy('categorys.name', 'asc');

        $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
        if (!$exist_categorys_id) {
            $query->where(function ($q) {
                $q->where('categorys.key', '=', 'OFFICE_EXPENSES')
                    ->orWhere('categorys.key', '=', 'DINING_ROOM')
                    ->orWhere('categorys.key', '=', 'MAINTENANCE_CLEANING')
                    ->orWhere('categorys.key', '=', 'ELECTRIC')
                    ->orWhere('categorys.key', '=', 'TRANSPORT');
            });
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('operation_type.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }

    public function indexSearchWithoutPaying($search, $contracts_id): LengthAwarePaginator
    {
        $query = Expense::query()->select('expenses.*')
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('payments', 'payments.expenses_id', '=', 'expenses.id')
            ->where('payments.expenses_id', '=', null);

        if (isset($contracts_id)) {
            if (is_numeric($contracts_id) && $contracts_id > 0) {
                $query->where('expenses.contracts_id', '=', $contracts_id);
            }

            if (is_numeric($contracts_id) && $contracts_id == 0) {
                $query->where('expenses.contracts_id', '=', null);
            }
        }

        if (!empty($search)) {
            $search = urldecode($search);
            $search = trim($search);

            $query->where(function ($q) use ($search) {
                $q->where('contracts.folio', 'like', "%$search%")
                    ->orWhere('products.name', 'like', "%$search%")
                    ->orWhere('products.description', 'like', "%$search%")
                    ->orWhere('products.number', 'like', "%$search%")
                    ->orWhere('expenses.folio', 'like', "%$search%");
            });
        }

        return $query->paginate(50);
    }

    public function queryCollectionTotalInvoice($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->selectRaw('
        categorys.name as category_name,
        AVG(expenses.percent),
        SUM(expenses.fee_base_currency) as service_fee,
        SUM(expenses.amount_money) as price_mxn,
        MAX(expenses.date_created) as latest_date_created,
        MAX(expenses.id) as latest_id
    ')->groupBy('categorys.id', 'categorys.name')
            ->orderBy('latest_date_created', 'desc')
            ->orderBy('latest_id', 'desc');

        $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
        if (!$exist_categorys_id) {
            $query->where(function ($q) {
                $q->where('categorys.key', '=', 'OFFICE_EXPENSES')
                    ->orWhere('categorys.key', '=', 'DINING_ROOM')
                    ->orWhere('categorys.key', '=', 'MAINTENANCE_CLEANING')
                    ->orWhere('categorys.key', '=', 'ELECTRIC')
                    ->orWhere('categorys.key', '=', 'TRANSPORT');
            });
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('operation_type.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }

    public function queryInvoiceGeneral($filter, $orderBy, $direction)
    {
        $query = Expense::query()
            ->join('products', 'products.id', '=', 'expenses.products_id')
            ->join('currency_exchange_rates', 'currency_exchange_rates.id', '=', 'expenses.currency_exchange_rates_id')
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('companies', 'companies.id', '=', 'contracts.companies_id')
            ->selectRaw('
        contracts.folio as contract_folio,
        MAX(currency_exchange_rates.date) as currency_date,
        MAX(currency_exchange_rates.rate) as currency_rate,
        AVG(currency_exchange_rates.rate) as average_currency_rate,
        DATE(FROM_UNIXTIME(AVG(UNIX_TIMESTAMP(currency_exchange_rates.date)))) as average_currency_date,
        SUM(expenses.amount_money) as amount_money,
        SUM(expenses.amount_money_target_currency) as amount_money_target_currency,
        SUM(expenses.iva_base_currency) as iva_base_currency,
        SUM(expenses.iva_target_currency) as iva_target_currency,
        SUM(expenses.total_base_currency) as total_base_currency,
        SUM(expenses.total_target_currency) as total_target_currency,
        MAX(expenses.date_created) as latest_date_created,
        MAX(expenses.id) as latest_id
    ')
            ->groupBy('contracts.id', 'contracts.folio')
            ->orderBy('latest_date_created', 'desc')
            ->orderBy('latest_id', 'desc');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('products.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'categorys_id') {
                    $val[0] = 'expenses.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('expenses.contracts_id', '!=', null)
                    : $query->where('expenses.contracts_id', '=', $val_contracts_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('categorys.id', '=', $val_categorys_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }
}

