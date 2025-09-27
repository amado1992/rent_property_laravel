<?php

namespace Modules\Invoice\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Inventory\Models\Inventory;
use Modules\Invoice\Models\Invoice;
use Modules\Invoice\Models\InvoiceService;

/**
 * Class Invoice Repository
 */
class InvoiceRepository extends BaseRepository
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
        return Invoice::class;
    }

    /**
     * Create
     */
    public function createEntity($input): Invoice
    {
        $invoice = $this->model()::create($input);

        $dateCurrent = Carbon::now();
        $input['date_created'] = $dateCurrent->toDateTimeString();

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $invoiceService = new InvoiceService();
                $invoiceService->invoices_id = $invoice->id;
                $invoiceService->products_id = $product['product_id'];
                $invoiceService->quantity = $product['amount'];
                $invoiceService->sales_price = $product['price'];
                $invoiceService->revenues = $product['total'];
                $invoiceService->save();

                $inventory = Inventory::query()->where('product_id', $product['product_id'])
                    ->where('branch_offices_id', $input['branch_offices_id'])
                    ->orderBy('date_created', 'desc')
                    ->first();

                if (!empty($inventory)) {
                    $inventory->sold += $product['amount'];
                    $inventory->quantity -= $product['amount'];
                    $inventory->fill((array)$inventory);
                    $inventory->save();
                }
            }
        }

        return $invoice;
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $invoice = $this->model()::find($id);
        $invoice->fill($input);
        $invoice->save();

        $invoiceServiceNotDeleteIds = [];

        if (isset($input['products']) && $input['product_id']) {
            foreach ($input['products'] as $product) {
                $invoiceService = InvoiceService::query()->where('products_id', $product['product_id'])
                    ->where('invoices_id', $invoice->id)->first();

                $inventory = Inventory::query()->where('product_id', $product['product_id'])
                    ->where('branch_offices_id', $input['branch_offices_id'])
                    ->orderBy('date_created', 'desc')
                    ->first();

                if ($invoiceService) {
                    if (!empty($inventory)) {
                        $sold = abs($inventory->sold - $invoiceService->quantity + $product['amount']);
                        $quantity = abs($inventory->quantity + $invoiceService->quantity - $product['amount']);

                        $inventory->sold = $sold;
                        $inventory->quantity = $quantity;
                        $inventory->fill((array)$inventory);
                        $inventory->save();
                    }

                    $invoiceService->fill((array)$invoiceService);
                    $invoiceService->save();
                    $invoiceServiceNotDeleteIds[] = $product['product_id'];
                } else {
                    $invoiceService = new InvoiceService();
                    $invoiceService->products_id = $product['product_id'];
                    $invoiceService->invoices_id = $invoice->id;
                    $invoiceService->save();
                    $invoiceServiceNotDeleteIds[] = $product['product_id'];

                    if (!empty($inventory)) {
                        $inventory->sold += $product['amount'];
                        $inventory->quantity -= $product['amount'];
                        $inventory->fill((array)$inventory);
                        $inventory->save();
                    }
                }
            }
        }

        InvoiceService::query()
            ->where('invoices_id', $invoice->id)
            ->whereNotIn('products_id', $invoiceServiceNotDeleteIds)
            ->delete();

        return $invoice;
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

    /**
     * Query build
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = $this->model()::query()->select('invoices.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $query = $query->where('invoices.folio', 'like', "%$val_search%")
                ->orWhere('invoices.observation', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'invoices.' . $val[0];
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
                $name = 'invoices.date_created';
                break;
        }

        return $name;
    }

    public function indexSearch($search): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $search = urldecode($search);
        $query = $this->model()::query();

        if (!empty($search)) {
            $query->where('invoices.folio', 'like', "%$search%")
                ->orWhere('invoices.observation', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}

