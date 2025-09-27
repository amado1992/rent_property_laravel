<?php

namespace Modules\CompanyAnnex\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

;

use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\TemporaryFile;
use Modules\CompanyAnnex\Exports\AnnexExport;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Contract\Models\Contract;
use Modules\Expense\Models\CurrencyExchangeRate;
use Modules\Expense\Models\Expense;
use Modules\Expense\Models\Mode;
use Modules\Expense\Models\OperationType;
use Modules\Expense\Repositories\ExpenseRepository;
use Modules\Payment\Models\Payment;
use Modules\Payment\Repositories\PaymentRepository;
use Modules\Product\Models\Product;

/**
 * Class Repository
 */
class CompanyAnnexRepository extends BaseRepository
{
    private $repositoryExpense;
    private $repositoryPayment;

    public function __construct(Application $app, ExpenseRepository $repositoryExpense, PaymentRepository $repositoryPayment)
    {
        parent::__construct($app);

        $this->repositoryExpense = $repositoryExpense;
        $this->repositoryPayment = $repositoryPayment;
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
        return CompanyAnnex::class;
    }

    /**
     * Create
     */
    public function createEntity($input)
    {
        $dateCurrent = Carbon::now();

        if (empty($input['date_created'])) {
            $input['date_created'] = $dateCurrent->toDateTimeString();
        }

        $annex = $this->model()::create($input);

        $internet = $this->getExpenseByProductKeyCreate('INTERNET');
        $furniture = $this->getExpenseByProductKeyCreate('FURNITURE');

        $operation = OperationType::query()->where('key', '=', 'None')->first();
        $mode = Mode::query()->where('key', '=', 'PENDING')->first();
        $contract = Contract::query()->where('id', '=', $input['contracts_id'])->first();

        if ($input['client_internet_rental_price'] > 0) {
            // CREATE EXPENSE INTERNET

            $inputExpense['amount_money'] = $input['client_internet_rental_price'];
            $inputExpense['contracts_id'] = $contract->id;
            $inputExpense['isProjection'] = false;
            $inputExpense['percent'] = $contract->percent;
            $inputExpense['products_id'] = $internet->id;
            $inputExpense['operation_type_id'] = null;
            $inputExpense['annexes_id'] = $annex->id;

            $expense = $this->repositoryExpense->createEntity($inputExpense);

            // CREATE PAYMENT INTERNET
            $endDate = Carbon::parse($contract->lease_start_date)->addDays(29);
            $inputPayment = [
                'payment_term' => $contract->payment_term,
                'payment_formats_id' => $contract->payment_formats_id,
                'amount_money' => $input['client_internet_rental_price'],
                'contracts_id' => $contract->id,
                'expiration_start_date' => $contract->lease_start_date,
                'expiration_end_date' => $endDate,
                'expenses_id' => $expense->id,
                'mode_id' => $mode->id
            ];

            $this->repositoryPayment->createEntity($inputPayment);
        }

        if ($input['client_furniture_rental_price'] > 0) {
            // CREATE EXPENSE FURNITURE
            $inputExpense['amount_money'] = $input['client_furniture_rental_price'];
            $inputExpense['contracts_id'] = $contract->id;
            $inputExpense['isProjection'] = false;
            $inputExpense['percent'] = $contract->percent;
            $inputExpense['products_id'] = $furniture->id;
            $inputExpense['operation_type_id'] = null;
            $inputExpense['annexes_id'] = $annex->id;

            $expense = $this->repositoryExpense->createEntity($inputExpense);

            // CREATE PAYMENT FURNITURE
            $endDate = Carbon::parse($contract->lease_start_date)->addDays(29);
            $inputPayment = [
                'payment_term' => $contract->payment_term,
                'payment_formats_id' => $contract->payment_formats_id,
                'amount_money' => $input['client_furniture_rental_price'],
                'contracts_id' => $contract->id,
                'expiration_start_date' => $contract->lease_start_date,
                'expiration_end_date' => $endDate,
                'expenses_id' => $expense->id,
                'mode_id' => $mode->id
            ];

            $this->repositoryPayment->createEntity($inputPayment);
        }

        return $annex;
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $row = $this->model()::find($id);

        $internetExpense = $this->getExpenseByProductKey($row->id, 'INTERNET');
        $furnitureExpense = $this->getExpenseByProductKey($row->id, 'FURNITURE');

        $internet = $this->getExpenseByProductKeyCreate('INTERNET');
        $furniture = $this->getExpenseByProductKeyCreate('FURNITURE');

        $contract = Contract::query()->where('id', '=', $input['contracts_id'])->first();
        $operation = OperationType::query()->where('key', '=', 'None')->first();
        $mode = Mode::query()->where('key', '=', 'PENDING')->first();

        $inputInternetExpense = [];
        $inputFurnitureExpense = [];

        // INTERNET
        if ($row->client_internet_rental_price > 0) {

            $inputInternetExpense['amount_money'] = $input['client_internet_rental_price'];
            $inputInternetExpense['percent'] = $contract->percent;
            $this->repositoryExpense->updateEntity($inputInternetExpense, $internetExpense->id);

            $internetPayment = Payment::query()->where('expenses_id', '=', $internetExpense->id)->first();

            if (!empty($internetPayment)) {

                if ($internetPayment->amount_money != $input['client_internet_rental_price']) {
                    fetchUsdRate();

                    $rate = CurrencyExchangeRate::where('base_currency', 'USD')
                        ->where('target_currency', 'MXN')
                        ->latest('date')
                        ->first();

                    $internetPayment->amount_money_target_currency = $input['client_internet_rental_price'] / $rate->rate; // MXN to USD
                    $internetPayment->currency_exchange_rates_id = $rate->id;
                    $internetPayment->amount_money = $input['client_internet_rental_price'];

                    $internetPayment->save();
                }
            }
        } else {
            if ($input['client_internet_rental_price'] > 0) {
                // CREATE EXPENSE INTERNET
                $inputExpense['amount_money'] = $input['client_internet_rental_price'];
                $inputExpense['contracts_id'] = $contract->id;
                $inputExpense['isProjection'] = false;
                $inputExpense['percent'] = $contract->percent;
                $inputExpense['products_id'] = $internet->id;
                $inputExpense['operation_type_id'] = null;
                $inputExpense['annexes_id'] = $row->id;

                $expense = $this->repositoryExpense->createEntity($inputExpense);

                // CREATE PAYMENT INTERNET
                $endDate = Carbon::parse($contract->lease_start_date)->addDays(29);
                $inputPayment = [
                    'payment_term' => $contract->payment_term,
                    'payment_formats_id' => $contract->payment_formats_id,
                    'amount_money' => $input['client_internet_rental_price'],
                    'contracts_id' => $contract->id,
                    'expiration_start_date' => $contract->lease_start_date,
                    'expiration_end_date' => $endDate,
                    'expenses_id' => $expense->id,
                    'mode_id' => $mode->id
                ];

                $this->repositoryPayment->createEntity($inputPayment);
            }
        }

        // FURNITURE
        if ($row->client_furniture_rental_price > 0) {
            $inputFurnitureExpense['amount_money'] = $input['client_furniture_rental_price'];
            $inputFurnitureExpense['percent'] = $contract->percent;
            $this->repositoryExpense->updateEntity($inputFurnitureExpense, $furnitureExpense->id);

            $furniturePayment = Payment::query()->where('expenses_id', '=', $furnitureExpense->id)->first();

            if (!empty($furniturePayment)) {
                if ($furniturePayment->amount_money != $input['client_internet_rental_price']) {

                    fetchUsdRate();

                    $rate = CurrencyExchangeRate::where('base_currency', 'USD')
                        ->where('target_currency', 'MXN')
                        ->latest('date')
                        ->first();

                    $furniturePayment->amount_money_target_currency = $input['client_furniture_rental_price'] / $rate->rate; // MXN to USD
                    $furniturePayment->currency_exchange_rates_id = $rate->id;
                    $furniturePayment->amount_money = $input['client_furniture_rental_price'];

                    $furniturePayment->save();
                }
            }
        } else {
            if ($input['client_furniture_rental_price'] > 0) {
                // CREATE EXPENSE FURNITURE
                $inputExpense['amount_money'] = $input['client_furniture_rental_price'];
                $inputExpense['contracts_id'] = $contract->id;
                $inputExpense['isProjection'] = false;
                $inputExpense['percent'] = $contract->percent;
                $inputExpense['products_id'] = $furniture->id;
                $inputExpense['operation_type_id'] = null;
                $inputExpense['annexes_id'] = $row->id;

                $expense = $this->repositoryExpense->createEntity($inputExpense);

                // CREATE PAYMENT FURNITURE
                $endDate = Carbon::parse($contract->lease_start_date)->addDays(29);
                $inputPayment = [
                    'payment_term' => $contract->payment_term,
                    'payment_formats_id' => $contract->payment_formats_id,
                    'amount_money' => $input['client_furniture_rental_price'],
                    'contracts_id' => $contract->id,
                    'expiration_start_date' => $contract->lease_start_date,
                    'expiration_end_date' => $endDate,
                    'expenses_id' => $expense->id,
                    'mode_id' => $mode->id
                ];

                $this->repositoryPayment->createEntity($inputPayment);
            }
        }

        $row->fill($input);
        $row->save();

        return $row;
    }

    private function getExpenseByProductKey($rowId, $productKey)
    {
        return Expense::query()
            ->select('expenses.*')
            ->join('products', 'products.id', 'expenses.products_id')
            ->join('categorys', 'categorys.id', 'products.categorys_id')
            ->where('categorys.key', 'FIXED_EXPENSE')
            ->where('expenses.annexes_id', $rowId)
            ->where('products.key', $productKey)
            ->first();
    }

    private function getExpenseByProductKeyCreate($productKey)
    {
        return Product::query()
            ->select('products.*')
            ->join('categorys', 'categorys.id', 'products.categorys_id')
            ->where('categorys.key', '=', 'FIXED_EXPENSE')
            ->where('products.key', $productKey)
            ->first();
    }

    /**
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @return mixed
     */
    public function filter(array $filter = [], string $orderBy = 'created_at', string $direction = 'ASC', int $paginate = 10)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = CompanyAnnex::query()
            ->join('contracts', 'contracts.id', '=', 'annexes.contracts_id')
            ->select('annexes.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where('contracts.folio', 'like', "%$val_search%")
                ->orWhere('contracts.mi_x', 'like', "%$val_search%")
                ->orWhere('contracts.contract_no', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'annexes.' . $val[0];
                $filter_new[] = $val;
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
                $name = 'annexes.date_created';
                break;
        }

        return $name;
    }

    public function indexSearch($search, $annexes_id): LengthAwarePaginator
    {
        $query = CompanyAnnex::query()
            ->join('contracts', 'contracts.id', '=', 'annexes.contracts_id')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('customers', 'customers.id', '=', 'contracts.customers_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id')
            ->select('annexes.*');

        if (!empty($annexes_id)) {
            $query->where('annexes.id', '=', $annexes_id);
        }

        if (!empty($search)) {
            $search = urldecode($search);
            $search = trim($search);

            $query->where(function ($q) use ($search) {
                $q->where('contracts.folio', 'like', "%$search%")
                    ->orWhere('properties.name', 'like', "%$search%")
                    ->orWhere('customers.reason_social', 'like', "%$search%")
                    ->orWhere('companies.name', 'like', "%$search%");
            });
        }

        return $query->paginate(50);
    }

    public function exportExcel($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10): string
    {
        $query = $this->queryBuildExportExcel($filter, $orderBy, $direction);

        $name = 'Anexos-Empresa-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new AnnexExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'AnnexExport']);

        return Storage::disk('public')->url($url);
    }

    public function queryBuildExportExcel($filter, $orderBy, $direction)
    {
        $query = CompanyAnnex::query()
            ->leftJoin('contracts', 'contracts.id', '=', 'annexes.contracts_id')
            ->leftJoin('companies', 'companies.id', '=', 'contracts.companies_id')
            ->leftJoin('properties', 'properties.id', '=', 'contracts.properties_id')
            ->leftJoin('customers', 'customers.id', '=', 'contracts.customers_id')
            ->leftJoin('status_company', 'status_company.id', '=', 'annexes.status_company_id')
            ->leftJoin('providers as furniture_companies', 'furniture_companies.id', '=', 'annexes.furniture_companies_id')
            ->select(['companies.name as company_name', 'contracts.folio as contract_folio', 'contracts.custom_folio', 'contracts.use_custom_folio',
                'properties.name as property_name', 'contracts.lease_start_date', 'contracts.lease_end_date', 'contracts.percent', 'annexes.client_rental_price', 'annexes.company_rental_price',
                'annexes.client_furniture_rental_price', 'annexes.company_furniture_rental_price', 'annexes.utility', 'annexes.payment_comments', 'contracts.signed_with_owner', 'properties.no_pets',
                'annexes.signed_seal', 'status_company.name as status_company_name', 'furniture_companies.reason_social as furniture_companies_name']);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('contracts.folio', 'like', "%$val_search%")
                    ->orWhere('companies.name', 'like', "%$val_search%")
                    ->orWhere('properties.name', 'like', "%$val_search%")
                    ->orWhere('customers.reason_social', 'like', "%$val_search%");
            });
        } else {
            foreach ($filter as $val) {
                $val[0] = 'annexes.' . $val[0];
                $filter_new[] = $val;
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

}

