<?php

namespace Modules\Contract\Repositories;

use App\Jobs\SendBulkEmailJob;
use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\TemporaryFile;
use Modules\CompanyAnnex\Models\StatusCompany;
use Modules\Contract\Models\Company;
use Modules\Contract\Models\Contract;
use Modules\Contract\Models\ContractServiceProduct;
use Modules\Expense\Models\Mode;
use Modules\Expense\Models\OperationType;
use Modules\Expense\Repositories\ExpenseRepository;
use Modules\Payment\Dtos\PaymentDto;
use Modules\Payment\Models\Payment;
use Modules\Payment\Repositories\PaymentRepository;
use Modules\Product\Models\Product;

/**
 * Class Repository
 */
class ContractRepository extends BaseRepository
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
        return Contract::class;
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

        $query = Contract::query();

        $contractOld = $query->where('customers_id', $input['customers_id'])
            ->where('properties_id', $input['properties_id'])
            ->first();

        if ($input['will_renew'] && !empty($contractOld)) {

            $input['folio'] = createFolioContract($contractOld->id, $contractOld->folio, $input['will_renew']);
        }

        $contract = $this->model()::create($input);

        if (!$input['will_renew']) {
            $folio = createFolioContract($contract->id, '', $input['will_renew']);
            $newContract = $query->find($contract->id);

            $newContract->folio = $folio;
            $newContract->save();
        }

        $_contract = $query->find($contract->id);
        $_contract->update([
            'folder_name' => 'contract_' . $_contract->folio . '_' . now()->format('Y-m-d')
        ]);

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $contractServiceProduct = new ContractServiceProduct();
                $contractServiceProduct->contracts_id = $contract->id;
                $contractServiceProduct->products_id = $product['product_id'];
                $contractServiceProduct->price = $product['price'];
                $contractServiceProduct->amount = $product['amount'];
                $contractServiceProduct->tax = $product['tax'];
                $contractServiceProduct->total = $product['total'];
                $contractServiceProduct->date_created = $input['date_created'];
                $contractServiceProduct->save();
            }
        }

        $services = Product::query()->select('products.*')
            ->join('categorys', 'categorys.id', 'products.categorys_id')
            ->where('categorys.key', '=', 'FIXED_EXPENSE')->get();

        $operation = OperationType::query()->where('key', '=', 'None')->first();
        $mode = Mode::query()->where('key', '=', 'PENDING')->first();

        // CREATE EXPENSE DEPARTMENT
        $department = $services->where('key', '=', 'DEPARTMENT')->first();

        $inputExpense['amount_money'] = $contract->rental_price;
        $inputExpense['contracts_id'] = $contract->id;
        $inputExpense['isProjection'] = false;
        $inputExpense['percent'] = $contract->percent;
        $inputExpense['products_id'] = $department->id;
        $inputExpense['operation_type_id'] = null;
        $inputExpense['fee_onetime'] = $contract->fee_onetime;
        $inputExpense['total_initial_onetime_expense'] = $contract->total_initial_onetime_expense;

        $expense = $this->repositoryExpense->createEntity($inputExpense);

        // CREATE PAYMENT DEPARTMENT
        $endDate = Carbon::parse($input['lease_start_date'])->addDays(29);
        $inputPayment = [
            'payment_term' => $input['payment_term'],
            'payment_formats_id' => $input['payment_formats_id'],
            'amount_money' => $contract->rental_price + $contract->total_initial_onetime_expense,
            'contracts_id' => $contract->id,
            'expiration_start_date' => $input['lease_start_date'],
            'expiration_end_date' => $endDate,
            'expenses_id' => $expense->id,
            'mode_id' => $mode->id
        ];

        $payment = $this->repositoryPayment->createEntity($inputPayment);

        if ($contract->property->includes_internet) {
            // CREATE EXPENSE INTERNET
            $internet = $services->where('key', '=', 'INTERNET')->first();
            $inputExpense['amount_money'] = $contract->internet;
            $inputExpense['products_id'] = $internet->id;

            $expense = $this->repositoryExpense->createEntity($inputExpense);

            // CREATE PAYMENT INTERNET
            $inputPayment['amount_money'] = $contract->internet;
            $inputPayment['expenses_id'] = $expense->id;

            $this->repositoryPayment->createEntity($inputPayment);
        }

        // CREATE EXPENSE SURPLUS
        $surplus = $services->where('key', '=', 'SURPLUS')->first();
        $inputExpense['amount_money'] = $contract->surplus;
        $inputExpense['products_id'] = $surplus->id;
        $inputExpense['fee_onetime'] = 0.00;
        $inputExpense['total_initial_onetime_expense'] = 0.00;

        $expense = $this->repositoryExpense->createEntity($inputExpense);

        // CREATE PAYMENT SURPLUS
        $inputPayment['amount_money'] = $contract->surplus;
        $inputPayment['expenses_id'] = $expense->id;

        $this->repositoryPayment->createEntity($inputPayment);

        try {
            $paymentDto = new PaymentDto($payment);
            $customer = $paymentDto->contract->customer;

            $this->sendToUser($customer, $paymentDto);
        } catch (\Exception $exception) {
            Log::error("Error in send email: {$exception->getMessage()}");

            return $contract;
        }

        return $contract;
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $dateCurrent = Carbon::now();

        $row = $this->model()::find($id);
        $row->fill($input);
        $row->save();

        $contractServiceProductNotDeleteIds = [];
        $fileNotDeleteIds = [];

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $contractServiceProduct = ContractServiceProduct::query()->where('products_id', $product['product_id'])
                    ->where('contracts_id', $row->id)->first();

                if ($contractServiceProduct) {
                    $contractServiceProduct->price = $product['price'];
                    $contractServiceProduct->amount = $product['amount'];
                    $contractServiceProduct->tax = $product['tax'];
                    $contractServiceProduct->total = $product['total'];

                    $contractServiceProduct->fill((array)$contractServiceProduct);
                    $contractServiceProduct->save();
                    $contractServiceProductNotDeleteIds[] = $product['product_id'];
                } else {
                    $contractServiceProduct = new ContractServiceProduct();
                    $contractServiceProduct->contracts_id = $row->id;
                    $contractServiceProduct->products_id = $product['product_id'];
                    $contractServiceProduct->price = $product['price'];
                    $contractServiceProduct->amount = $product['amount'];
                    $contractServiceProduct->tax = $product['tax'];
                    $contractServiceProduct->total = $product['total'];
                    $contractServiceProduct->date_created = $dateCurrent->toDateTimeString();

                    $contractServiceProduct->save();
                    $contractServiceProductNotDeleteIds[] = $product['product_id'];
                }
            }
        }

        if (isset($input['any_files']) && $input['any_files']) {
            foreach ($input['any_files'] as $url) {
                if ($url['id'] == 0) {
                    $url['contracts_id'] = $row->id;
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

        $fileDelete = AnyFile::query()->where('contracts_id', '=', $row->id)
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

        AnyFile::query()->where('contracts_id', '=', $row->id)
            ->whereNotIn('id', $fileNotDeleteIds)
            ->delete();

        ContractServiceProduct::query()
            ->where('contracts_id', $row->id)
            ->whereNotIn('products_id', $contractServiceProductNotDeleteIds)
            ->delete();

        return $row;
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
        $query = $this->model()::query()->select('contracts.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = trim($val_search);

            $query->where('contracts.folio', 'like', "%$val_search%")
                ->orWhere('contracts.mi_x', 'like', "%$val_search%")
                ->orWhere('contracts.contract_no', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'contracts.' . $val[0];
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
                $name = 'contracts.date_created';
                break;
        }

        return $name;
    }

    public function indexSearch($search, $contracts_id): LengthAwarePaginator
    {
        $query = Contract::query()->select('contracts.*')
            ->join('properties', 'properties.id', '=', 'contracts.properties_id')
            ->join('customers', 'customers.id', '=', 'contracts.customers_id');

        if (isset($contracts_id) && is_numeric($contracts_id) && $contracts_id > 0) {
            $query->where('contracts.id', '=', $contracts_id);
        }

        if (!empty($search)) {
            $search = urldecode($search);
            $search = trim($search);

            $query->where(function ($q) use ($search) {
                $q->where('contracts.folio', 'like', "%$search%")
                    ->orWhere('properties.name', 'like', "%$search%")
                    ->orWhere('customers.reason_social', 'like', "%$search%");
            });
        }

        return $query->paginate(50);
    }

    public function sendToUser($user, PaymentDto $dto)
    {
        $start = !empty($dto->expiration_start_date) ? ucfirst(Carbon::parse($dto->expiration_start_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        $end = !empty($dto->expiration_end_date) ? ucfirst(Carbon::parse($dto->expiration_end_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        $_data = [
            'subject' => 'Recibo de Pago de Alquiler',
            'receipt_number' => $dto->folio,
            'expiration_start_date' => $start,
            'expiration_end_date' => $end,
            'property_address' => $dto->contract->property->inline_address,
            'payment_method' => $dto->paymentFormat->description,
            'payment_concept' => 'Pago de alquiler correspondiente a ' . $dto->payment_term,
            'payment_period' => $dto->payment_term,
            'total_amount' => $dto->amount_money,
            'property_identifier' => $dto->contract->property->name,
            'tenant_name' => $dto->contract->customer->reason_social,
            'contract' => $dto->contract->folio,
            'company_name' => config('app.name'),
            'thank_you_message' => 'Gracias por su pronto pago.',
            'contact_email' => 'info@magno.com',
            'website' => 'https://magno.com',
        ];

        $data = [
            'subject' => 'Recibo de pago',
            'view' => 'contract::emails.bulk_email',
            'data' => $_data
        ];

        SendBulkEmailJob::dispatch($user, $data)->onQueue('notifications');
    }

    public function getAllAllowed()
    {
        return Company::select('id', 'key', 'name')->get();
    }

    public function getAllStatusCompany()
    {
        return StatusCompany::select('id', 'key', 'name', 'description')->get();
    }

    public function getAllOperationType()
    {
        return OperationType::select('id', 'key', 'name', 'description')->get();
    }

    public function getAllMode()
    {
        return Mode::select('id', 'key', 'name', 'description')->get();
    }
}

