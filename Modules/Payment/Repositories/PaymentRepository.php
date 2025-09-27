<?php

namespace Modules\Payment\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\TemporaryFile;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Contract\Models\Company;
use Modules\Expense\Models\CurrencyExchangeRate;
use Modules\Expense\Models\Expense;
use Modules\Expense\Models\Mode;
use Modules\Payment\Exports\InvoiceGeneralExport;
use Modules\Payment\Exports\InvoicesExport;
use Modules\Payment\Exports\PaidExport;
use Modules\Payment\Exports\PaymentCompanyExport;
use Modules\Payment\Models\Payment;
use Modules\Product\Models\Category;

/**
 * Class Repository
 */
class PaymentRepository extends BaseRepository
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
        return Payment::class;
    }

    /**
     * Create
     */
    public function createEntity($input)
    {
        $dateCurrent = Carbon::now();

        fetchUsdRate();

        $rate = CurrencyExchangeRate::where('base_currency', 'USD')
            ->where('target_currency', 'MXN')
            ->latest('date')
            ->first();

        $input['amount_money_target_currency'] = $input['amount_money'] / $rate->rate; // MXN to USD
        $input['currency_exchange_rates_id'] = $rate->id;

        $mode = Mode::query()->where('id', $input['mode_id'])->first();

        if ($mode->key == 'PAID') {
            if (empty($input['paid_date'])) {
                $input['paid_date'] = $dateCurrent->toDateTimeString();
            }
        }

        if ($mode->key == 'PROJECTION') {
            $input['projection_date'] = $dateCurrent->toDateTimeString();
            $input['projection_amount_money_target_currency'] = $input['projection_amount_money'] / $rate->rate; // MXN to USD
            $input['was_projection'] = true;

            if (isset($input['expenses_id']) && !empty($input['expenses_id'])) {
                Expense::query()->where('id', '=', $input['expenses_id'])->update(['isProjection' => true]);
            }

        } else {
            if (isset($input['expenses_id']) && !empty($input['expenses_id'])) {
                Expense::query()->where('id', '=', $input['expenses_id'])->update(['isProjection' => false]);
            }
        }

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
        $mode = Mode::query()->where('id', $input['mode_id'])->first();
        $fileNotDeleteIds = [];
        $dateCurrent = Carbon::now();

        if ($input['amount_money'] != $row->amount_money || $input['projection_amount_money'] != $row->projection_amount_money) {
            fetchUsdRate();

            $rate = CurrencyExchangeRate::where('base_currency', 'USD')
                ->where('target_currency', 'MXN')
                ->latest('date')
                ->first();

            $input['amount_money_target_currency'] = $input['amount_money'] / $rate->rate; // MXN to USD
            $input['currency_exchange_rates_id'] = $rate->id;

            if ($mode->key == 'PROJECTION') {
                $input['projection_amount_money_target_currency'] = $input['projection_amount_money'] / $rate->rate; // MXN to USD
            }
        }

        if ($mode->key == 'PAID') {
            if (empty($input['paid_date'])) {
                $input['paid_date'] = $dateCurrent->toDateTimeString();
            }
        }

        if ($mode->key == 'PROJECTION') {
            $input['was_projection'] = true;
            if (isset($input['expenses_id']) && !empty($input['expenses_id'])) {
                Expense::query()->where('id', '=', $input['expenses_id'])->update(['isProjection' => true]);
            }
        } else {
            if (isset($input['expenses_id']) && !empty($input['expenses_id'])) {
                Expense::query()->where('id', '=', $input['expenses_id'])->update(['isProjection' => false]);
            }
        }

        $row = $this->model()::find($id);
        $row->fill($input);
        $row->save();

        if (isset($input['any_files']) && $input['any_files']) {
            foreach ($input['any_files'] as $url) {
                if ($url['id'] == 0) {
                    $url['payments_id'] = $row->id;
                    $file = AnyFile::query()->create($url);

                    $fileNotDeleteIds[] = $file->id;
                } else {
                    $file = AnyFile::query()->find($url['id']);
                    $file->post_image = $url['post_image'];
                    $file->save();

                    $fileNotDeleteIds[] = $url['id'];
                }
            }
        }

        $fileDelete = AnyFile::query()->where('payments_id', '=', $row->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->get();

        foreach ($fileDelete as $file) {

            $temporaryFile = TemporaryFile::query()->where('url', '=', $file->url)->first();

            if (!empty($temporaryFile)) {
                $temporaryFile->forceDelete();
            } else {
                if (Storage::disk('public')->exists($file->url)) {
                    Storage::disk('public')->delete($file->url);
                }
            }
        }

        AnyFile::query()->where('payments_id', '=', $row->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->delete();

        return $row;
    }

    /**
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @param int|null $contractId
     * @param int|null $annexId
     * @return mixed
     */
    public function filter(array $filter = [], string $orderBy = 'created_at', string $direction = 'ASC', int $paginate = 10, int|null $contractId, int|null $annexId)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction, $contractId, $annexId);

        return $query->paginate($paginate);
    }

    public function queryBuild($filter, $orderBy, $direction, $contractId, $annexId)
    {
        $query = Payment::query()->select('payments.*')
            ->leftJoin('expenses', 'expenses.id', '=', 'payments.expenses_id')
            ->leftJoin('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('contracts', 'contracts.id', '=', 'payments.contracts_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id');

        if (isset($contractId) && is_numeric($contractId)) {
            if ($contractId > 0) {
                $query->where('payments.contracts_id', '=', $contractId);
            }

            if ($contractId == 0) {
                $query->where('payments.annexes_id', '=', null);
            }
        }

        if (isset($annexId) && is_numeric($annexId)) {
            if ($annexId > 0) {
                $query->where('payments.annexes_id', '=', $annexId);
            }

            if ($annexId == 0) {
                $query->where('payments.annexes_id', '!=', null);
            }
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('products.name', 'like', "%$val_search%")
                    ->orWhere('products.description', 'like', "%$val_search%")
                    ->orWhere('products.number', 'like', "%$val_search%")
                    ->orWhere('payments.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id') {
                    $val[0] = 'payments.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('payments.contracts_id', '!=', null)
                    : $query->where('payments.contracts_id', '=', $val_contracts_id);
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
                $name = 'payments.date_created';
                break;
        }

        return $name;
    }

    public function indexSearch($search): LengthAwarePaginator
    {
        $search = urldecode($search);
        $query = $this->model()::query();

        if (!empty($search)) {
            $search = urldecode($search);
            $query->where('payments.folio', 'like', "%$search%");
        }

        return $query->paginate(10);
    }

    public function exportExcel($id, $filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10): string
    {
        $query = $this->exportExcelPaymentCompany($id, $filter, $orderBy, $direction);

        $name = 'Facturas-Empresa-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new PaymentCompanyExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PaymentCompanyExport']);

        return Storage::disk('public')->url($url);
    }

    public function exportExcelPaymentCompany($id, $filter, $orderBy, $direction)
    {
        // Paso 1: Obtener empresas con sus relaciones básicas (sin pagos)
        $companyQuery = CompanyAnnex::query()
            ->with(['contract', 'contract.property', 'contract.company', 'statusCompany']);

        // Filtro por ID si existe
        if ($id > 0) {
            $companyQuery->where('annexes.id', '=', $id);
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);

        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $companyQuery = $companyQuery->where(function ($query) use ($val_search) {
                $query->whereHas('contract', function ($query) use ($val_search) {
                    $query->where('folio', 'like', '%' . $val_search . '%');
                })->orWhereHas('contract.property', function ($query) use ($val_search) {
                    $query->where('name', 'like', '%' . $val_search . '%');
                })->orWhereHas('contract.company', function ($query) use ($val_search) {
                    $query->where('name', 'like', '%' . $val_search . '%');
                });
            });
        } else {
            foreach ($filter as $val) {
                // Excluimos los filtros de fechas de pagos
                if ($val[0] != 'expiration_start_date' && $val[0] != 'expiration_end_date') {
                    $val[0] = 'annexes.' . $val[0];
                    $filter_new[] = $val;
                }
            }
        }

        // Aplicar ordenamiento
        if ($orderBy !== 'created_at') {
            $orderBy = 'annexes.' . 'date_created';
        }
        $companyQuery = buildFilterQuery($filter_new, $companyQuery, $orderBy, $direction);

        // Obtener las empresas
        $companies = $companyQuery->get();

        // Paso 2: Para cada empresa, obtener sus pagos con filtros aplicables
        $data = [];

        foreach ($companies as $company) {
            // Construir la fila base con datos de la empresa
            $row = [
                'annex' => $company['contract']['use_custom_folio']
                    ? $company['contract']['custom_folio']
                    : " " . $company['contract']['folio'],
                'property' => $company['contract']['property']['name'],
                'company' => $company['contract']['company']['name'],
                'start' => $company['contract']['lease_start_date'],
                'end' => $company['contract']['lease_end_date'],
                'status_company' => $company['statusCompany']['name']
            ];

            // Inicializar meses
            $months = [
                'Enero' => 0.00, 'Febrero' => 0.00, 'Marzo' => 0.00,
                'Abril' => 0.00, 'Mayo' => 0.00, 'Junio' => 0.00,
                'Julio' => 0.00, 'Agosto' => 0.00, 'Septiembre' => 0.00,
                'Octubre' => 0.00, 'Noviembre' => 0.00, 'Diciembre' => 0.00,
            ];

            // Query para pagos de esta empresa con posibles filtros
            $paymentsQuery = $company->payments();

            // Aplicar filtros de fechas si existen
            $exist_start_date = existFieldInFilter('expiration_start_date', $filter, $val_expiration_start_date);
            $exist_end_date = existFieldInFilter('expiration_end_date', $filter, $val_expiration_end_date);

            if ($exist_start_date) {
                $paymentsQuery->where('expiration_start_date', '>=', $val_expiration_start_date);
            }
            if ($exist_end_date) {
                $paymentsQuery->where('expiration_end_date', '<=', $val_expiration_end_date);
            }

            // Obtener pagos filtrados
            $payments = $paymentsQuery->get();

            // Procesar pagos
            foreach ($payments as $payment) {
                $startDate = Carbon::parse($payment['expiration_start_date']);
                $month = $startDate->format('F');
                $monthSpanish = $this->translateMonth($month);

                if (array_key_exists($monthSpanish, $months)) {
                    $months[$monthSpanish] += (double)$payment['amount_money'];
                }
            }

            // Combinar datos
            $row = array_merge($row, $months);
            $data[] = $row;
        }

        return collect($data);
    }

    /**
     * Traduce el nombre de un mes de inglés a español.
     * Si el mes no existe o ya está en español, lo devuelve sin cambios.
     *
     * @param $monthEnglish
     * @return string Nombre del mes en español
     */
    private function translateMonth($monthEnglish)
    {
        $months = [
            'January' => 'Enero',
            'February' => 'Febrero',
            'March' => 'Marzo',
            'April' => 'Abril',
            'May' => 'Mayo',
            'June' => 'Junio',
            'July' => 'Julio',
            'August' => 'Agosto',
            'September' => 'Septiembre',
            'October' => 'Octubre',
            'November' => 'Noviembre',
            'December' => 'Diciembre',

            // Versiones abreviadas (opcional)
            'Jan' => 'Ene',
            'Feb' => 'Feb',
            'Mar' => 'Mar',
            'Apr' => 'Abr',
            'Jun' => 'Jun',
            'Jul' => 'Jul',
            'Aug' => 'Ago',
            'Sep' => 'Sep',
            'Oct' => 'Oct',
            'Nov' => 'Nov',
            'Dec' => 'Dic'
        ];

        // Convertir primera letra a mayúscula por si acaso
        $monthEnglish = ucfirst(strtolower($monthEnglish));

        return $months[$monthEnglish] ?? $monthEnglish;
    }


    public function exportExcelContract($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10): string
    {
        existFieldInFilter('companies_id', $filter, $val_companies_id);

        $company = Company::query()->where('companies.id', '=', $val_companies_id)->first();
        $name = 'PAGO' . '-' . Carbon::now()->format('d-m-Y H.i.s');
        $url = 'temporaryFiles/' . $name . '.xlsx';

        $exist_view_design = existFieldInFilter('view_design', $filter, $val_view_design);

        if ($exist_view_design) {

            if ($val_view_design == 'INVOICE_GENERAL') {
                $name = 'FACTURA GENERAL-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryInvoiceGeneral($filter, $orderBy, $direction);

                (new InvoiceGeneralExport($query))->store($url, 'public');
            }

            if ($val_view_design == 'INVOICE_BY_COMPANY') {
                $name = 'FACTURAS POR EMPRESA-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryInvoiceList($filter, $orderBy, $direction);

                $organizedInvoices = $this->organizeInvoices($query->get());

                (new InvoicesExport($organizedInvoices))->store($url, 'public');
            }

            if ($val_view_design == 'PAID') {
                $name = 'PAGADO-' . ($company->name ?? '') . ' ' . Carbon::now()->format('d-m-Y H.i.s');
                $url = 'temporaryFiles/' . $name . '.xlsx';
                $query = $this->queryPaidList($filter, $orderBy, $direction);

                (new PaidExport($query))->store($url, 'public');
            }
        }

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PaymentExport']);

        return Storage::disk('public')->url($url);
    }

    public function queryInvoiceList($filter, $orderBy, $direction)
    {
        $query = Payment::query()
            ->select(['expenses.folio as expense_folio', 'products.name as product_name', 'products.description as product_description', 'operation_type.name as operation_type_name',
                'expenses.date_created as expense_date', 'expenses.amount_money as expense_amount', 'expenses.percent as expense_percent', 'contracts.folio as contract_folio',
                'providers.reason_social as provider_name', 'branch_offices.name as branch_offices_name', 'properties.name as property_name', 'expenses.iva_base_currency as iva_base_currency',
                'expenses.total_base_currency as total_base_currency', 'companies.name as company_name', 'properties.address as property_address', 'expenses.fee_base_currency as fee_base_currency',
                'payments.amount_money as payment_amount_money', 'payments.paid_date as payment_paid_date', 'payments.folio as payment_folio', 'currency_exchange_rates.date as currency_date',
                'currency_exchange_rates.rate as currency_rate', 'payments.amount_money_target_currency as amount_money_target_currency', 'expenses.fee_target_currency as fee_target_currency',
                'payment_currency_exchange_rates.rate as payment_currency_rate'])
            ->leftJoin('contracts', 'contracts.id', '=', 'payments.contracts_id')
            ->leftJoin('expenses', 'expenses.id', '=', 'payments.expenses_id')
            ->leftJoin('currency_exchange_rates', 'currency_exchange_rates.id', '=', 'expenses.currency_exchange_rates_id')
            ->leftJoin('currency_exchange_rates as payment_currency_exchange_rates', 'payment_currency_exchange_rates.id', '=', 'payments.currency_exchange_rates_id')
            ->leftJoin('branch_offices', 'branch_offices.id', '=', 'expenses.branch_offices_id')
            ->leftJoin('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('providers', 'providers.id', '=', 'expenses.providers_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->leftJoin('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id')
            ->where('payments.paid_date', '!=', null)
            ->where('products.key', '=', 'DEPARTMENT');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('operation_type.name', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%")
                    ->orWhere('payments.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id' && $val[0] != 'mode_id') {
                    $val[0] = 'payments.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('payments.contracts_id', '!=', null)
                    : $query->where('payments.contracts_id', '=', $val_contracts_id);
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

    public function organizeInvoices($payments): Collection
    {
        return $payments->groupBy('contract_folio')->map(function ($contractPayments, $contractFolio) {
            $firstPayment = $contractPayments->first();
            $exchangeRate = $firstPayment->currency_rate ?? 18.9083;

            // Organizar pagos por mes
            $months = $contractPayments->groupBy(function ($payment) {
                return Carbon::parse($payment->payment_paid_date)->format('Y-m');
            });

            // Calcular totales
            $subtotalMxn = $contractPayments->sum('payment_amount_money');
            $feeMxn = $contractPayments->sum('fee_base_currency');
            $totalMxn = $subtotalMxn + $feeMxn;

            $subtotalUsd = $contractPayments->sum('amount_money_target_currency');
            $feeUsd = $contractPayments->sum('fee_target_currency');
            $totalUsd = $subtotalUsd + $feeUsd;

            return [
                'contract' => $contractFolio,
                'property' => $firstPayment->property_name,
                'exchange_rate' => $exchangeRate,
                'months' => $months,
                'totals' => [
                    'mxn' => [
                        'subtotal' => $subtotalMxn,
                        'fee' => $feeMxn,
                        'total' => $totalMxn,
                        'fee_third' => $feeMxn / 3
                    ],
                    'usd' => [
                        'subtotal' => $subtotalUsd,
                        'fee' => $feeUsd,
                        'total' => $totalUsd
                    ]
                ]
            ];
        });
    }

    public function queryPaidList($filter, $orderBy, $direction)
    {
        $query = Payment::query()
            ->select(['expenses.folio as expense_folio', 'products.name as product_name', 'products.description as product_description',
                'expenses.date_created as expense_date', 'expenses.amount_money as expense_amount', 'expenses.percent as expense_percent', 'contracts.folio as contract_folio',
                'properties.name as property_name', 'expenses.iva_base_currency as iva_base_currency', 'expenses.total_base_currency as total_base_currency', 'properties.address as property_address',
                'expenses.fee_base_currency as fee_base_currency', 'payments.amount_money as payment_amount_money', 'payments.paid_date as payment_paid_date', 'payments.folio as payment_folio',
                'payments.amount_money_target_currency as amount_money_target_currency', 'expenses.fee_target_currency as fee_target_currency',
                'contracts.lease_start_date', 'contracts.lease_end_date', 'expenses.price_with_vat', 'contracts.percent as contract_percent', 'expenses.price_with_vat_and_fee',
                'contracts.mi_x'])
            ->leftJoin('contracts', 'contracts.id', '=', 'payments.contracts_id')
            ->leftJoin('expenses', 'expenses.id', '=', 'payments.expenses_id')
            ->leftJoin('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->leftJoin('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id')
            ->where('payments.annexes_id', '=', null);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('expenses.folio', 'like', "%$val_search%")
                    ->orWhere('contracts.folio', 'like', "%$val_search%")
                    ->orWhere('payments.folio', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id') {
                    $val[0] = 'payments.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('payments.contracts_id', '!=', null)
                    : $query->where('payments.contracts_id', '=', $val_contracts_id);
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

    public function queryInvoiceGeneral($filter, $orderBy, $direction)
    {
        $query = Payment::query()
            ->leftJoin('expenses', 'expenses.id', '=', 'payments.expenses_id')
            ->leftJoin('products', 'products.id', '=', 'expenses.products_id')
            ->leftJoin('currency_exchange_rates', 'currency_exchange_rates.id', '=', 'expenses.currency_exchange_rates_id')
            ->join('contracts', 'contracts.id', '=', 'expenses.contracts_id')
            ->leftJoin('operation_type', 'operation_type.id', '=', 'expenses.operation_type_id')
            ->leftJoin('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id')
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
                if ($val[0] != 'contracts_id' && $val[0] != 'view_design' && $val[0] != 'companies_id') {
                    $val[0] = 'payments.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_contracts_id = existFieldInFilter('contracts_id', $filter, $val_contracts_id);
            if ($exist_contracts_id) {
                $val_contracts_id == 0
                    ? $query->where('payments.contracts_id', '!=', null)
                    : $query->where('payments.contracts_id', '=', $val_contracts_id);
            }

            $exist_companies_id = existFieldInFilter('companies_id', $filter, $val_companies_id);
            if ($exist_companies_id) {
                $query->where('companies.id', '=', $val_companies_id);
            }
        }

        return buildFilterQueryCustom($filter_new, $query);
    }

}

