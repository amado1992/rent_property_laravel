<?php

namespace Modules\Order\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\TemporaryFile;
use Modules\Customer\Models\Customer;
use Modules\Inventory\Models\Inventory;
use Modules\Order\Exports\OrdersExport;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;

/**
 * Class Order Repository
 */
class OrderRepository extends BaseRepository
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
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Order::class;
    }

    /**
     * Create order
     * @param $input
     * @return Order
     */
    public function createEntity($input)
    {
        $order = Order::query()->orderBy('id', 'desc')->first();
        $result = new Order();

        if (empty($order)) {
            $id = 0;
        } else {
            $id = $order->id;
        }

        $input['folio'] = createUniqueCode('O', $id, 4);

        $input['user_created_id'] = Auth::user()->id;
        $input['user_updated_id'] = Auth::user()->id;

        $dateCurrent = Carbon::now();
        $input['date_created'] = $dateCurrent->toDateTimeString();

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $input['product_id'] = $product['product_id'];
                $input['quantity'] = $product['amount'];
                $input['sales_price'] = $product['price'];
                $input['revenues'] = $product['total'];
                $result = Order::create($input);

                $inventory = Inventory::query()->where('product_id', $product['product_id'])
                    ->where('branch_offices_id', $input['branch_offices_id'])
                    ->orderBy('date_created', 'desc')
                    ->first();

                if (!empty($inventory)) {
                    $inventory->sold = $inventory->sold + $product['amount'];
                    $inventory->fill((array)$inventory);
                    $inventory->save();
                }
            }
        }

        return $result;
    }

    /**
     * Update order
     * @param $input
     * @param $id
     * @return mixed
     */
    public function updateEntity($input, $id)
    {
        $orderProductNotDeleteIds = [];
        $result = new Order();

        $input['user_updated_id'] = Auth::user()->id;

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $input['product_id'] = $product['product_id'];
                $input['quantity'] = $product['amount'];
                $input['sales_price'] = $product['price'];
                $input['revenues'] = $product['total'];

                $order = Order::query()->where('folio', $id)
                    ->where('product_id', $product['product_id'])
                    ->first();

                $inventory = Inventory::query()->where('product_id', $product['product_id'])
                    ->where('branch_offices_id', $input['branch_offices_id'])
                    ->orderBy('date_created', 'desc')
                    ->first();

                if ($order) {
                    if (!empty($inventory)) {
                        $inventory->sold = ($inventory->sold - $order->quantity) + $product['amount'];
                        $inventory->fill((array)$inventory);
                        $inventory->save();
                    }

                    $order->fill($input);
                    $order->save();
                    $orderProductNotDeleteIds[] = $product['product_id'];

                } else {
                    $order = Order::query()->where('folio', $id)->first();
                    $input['date_created'] = $order->created_at;
                    $result = Order::create($input);
                    $orderProductNotDeleteIds[] = $product['product_id'];

                    if (!empty($inventory)) {
                        $inventory->sold = $inventory->sold + $product['amount'];
                        $inventory->fill((array)$inventory);
                        $inventory->save();
                    }
                }
            }
        }

        Order::query()->where('folio', $id)
            ->whereNotIn('product_id', $orderProductNotDeleteIds)
            ->delete();

        return $result;
    }

    /**
     * List order
     * @param $filter
     * @param $orderBy
     * @param $direction
     * @param $paginate
     * @return mixed
     */
    public function filterOrders($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    /**
     * Filter orders
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = Order::with(['customer', 'branchOffices', 'customer.orderProducts', 'customer.orderProducts.product',
            'customer.fiscalRegimen', 'customer.useCFDI', 'customer.paymentMethod', 'customer.paymentFormat',
            'customer.cologne', 'customer.location', 'customer.municipality', 'customer.stateCountry', 'customer.country',
            'customer.postalCode'])
            ->select('folio', 'date_created', 'customer_id', 'branch_offices_id', 'url_file', 'total_quantity_products', 'total_revenues', 'observation')
            ->groupBy('folio', 'date_created', 'customer_id', 'branch_offices_id', 'url_file', 'total_quantity_products', 'total_revenues', 'observation');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query = $query->where(function ($query) use ($val_search) {
                $query->whereHas('customer', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                });
            })->orWhere('orders.folio', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                if ($val[0] != 'reason_social') {
                    $val[0] = 'orders.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_reason_social = existFieldInFilter('reason_social', $filter, $val_reason_social);
            if ($exist_reason_social) {
                $query->whereHas('customer', function ($query) use ($val_reason_social) {
                    $query->where('reason_social', 'like', '%' . $val_reason_social . '%');
                });
            }
        }

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function allExportExcel($filter = [])
    {
        $query = $this->queryBuildExcel($filter, 'date_created', 'desc');

        $name = 'Ordenes-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new OrdersExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'OrdersExport']);

        return Storage::disk('public')->url($url);
    }

    /**
     * Filter orders
     */
    public function queryBuildExcel($filter, $orderBy, $direction)
    {
        $query = Order::with(['customer', 'branchOffices', 'product']);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query = $query->where(function ($query) use ($val_search) {
                $query->whereHas('customer', function ($query) use ($val_search) {
                    $query->where('reason_social', 'like', '%' . $val_search . '%');
                });
            })->orWhere('orders.folio', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                if ($val[0] != 'reason_social') {
                    $val[0] = 'orders.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_reason_social = existFieldInFilter('reason_social', $filter, $val_reason_social);
            if ($exist_reason_social) {
                $query->whereHas('customer', function ($query) use ($val_reason_social) {
                    $query->where('reason_social', 'like', '%' . $val_reason_social . '%');
                });
            }
        }

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    /**
     * Get the 5 branches with the most ordered products
     */
    public function topBranchOffices(): \Illuminate\Http\JsonResponse
    {
        // Get the 5 branches with the most ordered products
        $topBranchOffices = Order::query()
            ->select('branch_offices.name', DB::raw('COUNT(DISTINCT orders.folio) as total_orders'))
            ->join('branch_offices', 'branch_offices.id', '=', 'orders.branch_offices_id')
            ->groupBy('branch_offices.id', 'branch_offices.name')
            ->orderByDesc('total_orders')
            ->limit(5)
            ->get();

        $branchOffices = [];
        $totalOrders = [];

        foreach ($topBranchOffices as $value) {
            $branchOffices[] = $value->name;
            $totalOrders[] = $value->total_orders;
        }

        return response()->json([
            'branchOffices' => $branchOffices,
            'totalOrders' => $totalOrders
        ]);
    }

    /**
     * Get the 5 products with the most ordered products
     */
    public function topProducts(): \Illuminate\Http\JsonResponse
    {
        // Get the 5 products with the most ordered products
        $topProducts = Order::query()
            ->select('products.number', DB::raw('SUM(orders.quantity) as total_products'))
            ->join('products', 'products.id', '=', 'orders.product_id')
            ->groupBy('orders.product_id', 'products.number')
            ->limit(5)
            ->orderByDesc('total_products')
            ->get();

        $products = [];
        $totalProducts = [];

        foreach ($topProducts as $value) {
            $products[] = $value->number;
            $totalProducts[] = $value->total_products;
        }

        return response()->json([
            'products' => $products,
            'totalProducts' => $totalProducts
        ]);
    }

    /**
     * Get totals
     */
    public function totals(): \Illuminate\Http\JsonResponse
    {
        $countOrder = Order::query()->select("orders.folio")->distinct()->get()->count();
        $countBranchOffice = BranchOffice::query()->count();
        $countCustomer = Customer::query()->count();
        $countProducts = Product::query()->count();
        return response()->json([
            'countOrder' => $countOrder,
            'countBranchOffice' => $countBranchOffice,
            'countCustomer' => $countCustomer,
            'countProducts' => $countProducts

        ]);
    }
}

