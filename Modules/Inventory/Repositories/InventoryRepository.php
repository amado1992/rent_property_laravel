<?php

namespace Modules\Inventory\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\TemporaryFile;
use Modules\Inventory\Exports\InventoriesExport;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;

/**
 * Class Order Repository
 */
class InventoryRepository extends BaseRepository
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
        return Inventory::class;
    }

    /**
     * Create inventory
     * @param $input
     * @return Inventory
     */
    public function createEntity($input): Inventory
    {
        $input['user_created_id'] = Auth::user()->id;
        $input['user_updated_id'] = Auth::user()->id;

        $dateCurrent = Carbon::now();

        if (empty($input['date_created'])) {
            $input['date_created'] = $dateCurrent->toDateTimeString();
        }

        $inventory = Inventory::create($input);

        $motive = MotiveMovement::query()->where('operation', '=', 'SUM')->first();

        Movement::create([
            'date' => $dateCurrent->toDateString(),
            'amount' => $input['quantity'],
            'balance' => $input['quantity'],
            'observation' => 'Creación',
            'inventory_id' => $inventory->id,
            'motive_movement_id' => $motive->id,
            'user_id' => Auth::user()->id
        ]);

        return $inventory;
    }

    /**
     * Update order
     */
    public function updateEntity($input, $id)
    {
        $input['user_updated_id'] = Auth::user()->id;
        $inventory = Inventory::find($id);

        $old_quantity = $inventory->quantity;
        $amount = 0;
        $motiveMovementId = null;
        $dateCurrent = Carbon::now();

        if ($input['quantity'] < $old_quantity) {
            $amount = $old_quantity - $input['quantity'];
            $motive = MotiveMovement::query()->where('operation', '=', 'SUBTRACTION')->first();
            $motiveMovementId = $motive->id;
        }

        if ($input['quantity'] > $old_quantity) {
            $amount = $input['quantity'] - $old_quantity;
            $motive = MotiveMovement::query()->where('operation', '=', 'SUM')->first();
            $motiveMovementId = $motive->id;
        }

        if ($input['quantity'] == $old_quantity) {
            $amount = 0;
            $motive = MotiveMovement::query()->where('operation', '=', 'ADJUSTMENT')->first();
            $motiveMovementId = $motive->id;
        }

        Movement::create([
            'date' => $dateCurrent->toDateString(),
            'amount' => $amount,
            'balance' => $input['quantity'],
            'observation' => 'Edición',
            'inventory_id' => $id,
            'motive_movement_id' => $motiveMovementId,
            'user_id' => Auth::user()->id
        ]);

        $inventory->fill($input);
        $inventory->save();

        return $inventory;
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
        $query = Inventory::query()
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('providers', 'providers.id', '=', 'products.provider_id')
            ->join('branch_offices', 'branch_offices.id', '=', 'inventories.branch_offices_id')
            ->select('inventories.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);

        if ($exist_search) {
            $val_search = urldecode($val_search);

            $query = $query->where('products.description', 'like', "%$val_search%")
                ->orWhere('products.number', 'like', "%$val_search%")
                ->orWhere('products.name', 'like', "%$val_search%")
                ->orWhere('branch_offices.name', 'like', "%$val_search%")
                ->orWhere('inventories.folio', 'like', "%$val_search%")
                ->orWhere('categorys.name', 'like', "%$val_search%")
                ->orWhere('providers.reason_social', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'categorys_id' && $val[0] != 'motive_movement_id'  && $val[0] != 'provider_id') {
                    $val[0] = 'inventories.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_motive_movement_id = existFieldInFilter('motive_movement_id', $filter, $val_motive_movement_id);
            if ($exist_motive_movement_id) {
                $query->whereHas('movements.motiveMovement', function ($query) use ($val_motive_movement_id) {
                    $query->where('id', '=', $val_motive_movement_id);
                });
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('products.categorys_id', '=', $val_categorys_id);
            }

            $exist_provider_id = existFieldInFilter('provider_id', $filter, $val_provider_id);
            if ($exist_provider_id) {
                $query->where('products.provider_id', '=', $val_provider_id);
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
                $name = 'inventories.date_created';
                break;
        }

        return $name;
    }

    public function allExportExcel($filter = [], $orderBy = 'date_created', $direction = 'desc', $paginate = 10, $title): string
    {
        $query = $this->queryBuildExcel($filter, $orderBy, $direction);

        $name = 'Materiales-Inventario-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new InventoriesExport($query, $title))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'InventoriesExport']);

        return Storage::disk('public')->url($url);
    }

    /**
     * Build query for Excel report.
     */
    public function queryBuildExcel($filter, $orderBy, $direction)
    {
        $query = Inventory::query()
            ->join('products', 'products.id', '=', 'inventories.product_id')
            ->join('branch_offices', 'branch_offices.id', '=', 'inventories.branch_offices_id')
            ->join('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('unit_measurements', 'unit_measurements.id', '=', 'products.unit_measurement_id')
            ->leftJoin('providers', 'providers.id', '=', 'products.provider_id')
            ->select(['inventories.*', 'products.number as product_number', 'products.description as product_description',
                'categorys.name as category_name', 'unit_measurements.description as unit_description', 'providers.reason_social as provider_reason_social']);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);

        if ($exist_search) {
            $val_search = urldecode($val_search);

            $query = $query->where('products.description', 'like', "%$val_search%")
                ->orWhere('products.number', 'like', "%$val_search%")
                ->orWhere('products.name', 'like', "%$val_search%")
                ->orWhere('branch_offices.name', 'like', "%$val_search%")
                ->orWhere('inventories.folio', 'like', "%$val_search%")
                ->orWhere('categorys.name', 'like', "%$val_search%")
                ->orWhere('providers.reason_social', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'categorys_id' && $val[0] != 'motive_movement_id' && $val[0] != 'provider_id') {
                    $val[0] = 'inventories.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_motive_movement_id = existFieldInFilter('motive_movement_id', $filter, $val_motive_movement_id);
            if ($exist_motive_movement_id) {
                $query->whereHas('movements.motiveMovement', function ($query) use ($val_motive_movement_id) {
                    $query->where('id', '=', $val_motive_movement_id);
                });
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('products.categorys_id', '=', $val_categorys_id);
            }

            $exist_provider_id = existFieldInFilter('provider_id', $filter, $val_provider_id);
            if ($exist_provider_id) {
                $query->where('products.provider_id', '=', $val_provider_id);
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function productExistsBranchOfficeInventory($input, $id)
    {
        $query = Inventory::query()->where('id', $id)
            ->where('product_id', $input['product_id'])
            ->where('branch_offices_id', $input['branch_office_id']);
        return $query->first();
    }

    public function getAllAllowedMotive()
    {
        return MotiveMovement::select('id', 'operation', 'name')->get();
    }

    public function pdfInventory($inventory_id, $filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Movement::query()
            ->select('inventories.folio', 'inventories.date_created', 'inventories.quantity', 'inventories.sales_price',
                'branch_offices.name as sucursal_name', 'products.number as product_number',
                'products.description as product_description', 'movements.number as movement_number', 'movements.date as movement_date',
                'movements.amount as movement_amount', 'movements.observation as movement_observation', 'movements.balance as movement_balance',
                'motive_movements.name as motive_name', 'motive_movements.operation as motive_operation', 'users.name as user_name', 'users.last_name as user_lastname')
            ->join('inventories', 'inventories.id', '=', 'movements.inventory_id')
            ->leftJoin('products', 'products.id', '=', 'inventories.product_id')
            ->leftJoin('categorys', 'categorys.id', '=', 'products.categorys_id')
            ->leftJoin('branch_offices', 'branch_offices.id', '=', 'inventories.branch_offices_id')
            ->leftJoin('providers', 'providers.id', '=', 'products.provider_id')
            ->leftJoin('motive_movements', 'motive_movements.id', '=', 'movements.motive_movement_id')
            ->leftJoin('users', 'users.id', 'movements.user_id');

        if ($inventory_id > 0) {
            $query->where('movements.inventory_id', '=', $inventory_id);
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query->where(function ($q) use ($val_search) {
                $q->where('movements.number', 'like', "%{$val_search}%")
                    ->orWhere('movements.observation', 'like', "%{$val_search}%")
                    ->orWhereRaw("concat(users.name, ' ', users.last_name) like ?", ["%{$val_search}%"])
                    ->orWhere('users.phone', 'like', "%{$val_search}%")
                    ->orWhere('users.email', 'like', "%{$val_search}%")
                    ->orWhere('inventories.folio', 'like', "%{$val_search}%")
                    ->orWhere('products.description', 'like', "%{$val_search}%")
                    ->orWhere('branch_offices.name', 'like', "%{$val_search}%")
                    ->orWhere('providers.reason_social', 'like', "%{$val_search}%")
                    ->orWhere('movements.observation', 'like', "%{$val_search}%");
            });
        } else {
            foreach ($filter as $val) {
                if ($val[0] != 'categorys_id' && $val[0] != 'motive_movement_id' && $val[0] != 'product_id' && $val[0] != 'branch_offices_id' && $val[0] != 'providers_id') {
                    $val[0] = 'movements.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_motive_movement_id = existFieldInFilter('motive_movement_id', $filter, $val_motive_movement_id);
            if ($exist_motive_movement_id) {
                $query->where('movements.motive_movement_id', '=', $val_motive_movement_id);
            }

            $exist_categorys_id = existFieldInFilter('categorys_id', $filter, $val_categorys_id);
            if ($exist_categorys_id) {
                $query->where('products.categorys_id', '=', $val_categorys_id);
            }

            $exist_product_id = existFieldInFilter('product_id', $filter, $val_product_id);
            if ($exist_product_id) {
                $query->where('inventories.product_id', '=', $val_product_id);
            }

            $exist_branch_offices_id = existFieldInFilter('branch_offices_id', $filter, $val_branch_offices_id);
            if ($exist_branch_offices_id) {
                $query->where('inventories.branch_offices_id', '=', $val_branch_offices_id);
            }

            $exist_providers_id = existFieldInFilter('providers_id', $filter, $val_providers_id);
            if ($exist_providers_id) {
                $query->where('products.provider_id', '=', $val_providers_id);
            }
        }

        $orderBy = 'movements.created_at';

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->get();
    }
}

