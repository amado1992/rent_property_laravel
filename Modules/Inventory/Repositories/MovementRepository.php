<?php

namespace Modules\Inventory\Repositories;

use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;

/**
 * Class MovementRepository
 * @package Modules\Inventory\Repositories
 * @version July 9, 2021, 1:52 pm UTC
 */
class MovementRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'date',
        'amount',
        'balance',
        'observation',
        'inventory_id',
        'motive_movement_id',
        'user_id'
    ];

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
        return Movement::class;
    }

    public function filter($inventory_id, $filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Movement::query()
            ->select('movements.*')
            ->join('inventories', 'inventories.id', '=', 'movements.inventory_id')
            ->leftJoin('products', 'products.id', '=', 'inventories.product_id')
            ->leftJoin('branch_offices', 'branch_offices.id', '=', 'inventories.branch_offices_id')
            ->leftJoin('providers', 'providers.id', '=', 'products.provider_id')
            ->leftJoin('users', 'users.id', 'movements.user_id');

        if ($inventory_id > 0) {
            $query->where('inventories.id', $inventory_id);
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

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function orderQueryBy($orderBy): string
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'number':
                $name = 'movements.number';
                break;
            case 'date':
                $name = 'movements.date';
                break;
            case 'user_name':
                $name = 'users.name';
                break;
        }

        return $name;
    }

    public function createEntity($input)
    {
        return Movement::create($input);
    }

    public function updateEntity($input, $id): bool
    {
        $movement = Movement::query()->find($id);
        $motive_movement = MotiveMovement::query()->find($movement->motive_movement_id);
        $inventory = Inventory::query()->find($input['inventory_id']);

        $old_amount = $movement->amount;
        $movement->amount = $motive_movement->operation == 'ADJUSTMENT' ? 0 : $input['amount'];
        $movement->user_id = Auth::user()->id;
        $movement->date = Carbon::now()->toDateString();
        $movement->observation = $input['observation'];

        switch ($motive_movement->operation) {
            case 'SUM':
                $movement->balance = $inventory->quantity - $old_amount + $input['amount'];
                $movement->save();

                $inventory->quantity = $movement->balance;
                $inventory->save();
                break;
            case 'SUBTRACTION':

                if ($input['amount'] > ($inventory->quantity + $old_amount)) {
                    return false;
                }

                $movement->balance = $inventory->quantity + $old_amount - $input['amount'];
                $movement->save();

                $inventory->quantity = $movement->balance;
                $inventory->save();
                break;
            case 'ADJUSTMENT':
                $movement->balance = $inventory->quantity;
                $movement->save();

                $inventory->quantity = $movement->balance;
                $inventory->save();
                break;
        }

        return true;
    }

    public function addMovement($motive_movement_id, $inventory, $input, $action)
    {
        $motive_movement = MotiveMovement::find($motive_movement_id);

        switch ($motive_movement->operation) {
            case 'SUM':
                $movement = [
                    'date' => Carbon::now(),
                    'amount' => $input['amount'],
                    'balance' => $inventory->quantity + $input['amount'],
                    'observation' => $input['observation'],
                    'inventory_id' => $inventory->id,
                    'motive_movement_id' => $motive_movement->id,
                    'user_id' => Auth::user()->id,
                    'orders_id' => $action
                ];

                Movement::create($movement);

                $inventory->quantity = $movement['balance'];
                $inventory->save();
                break;
            case 'SUBTRACTION':
                if ($input['amount'] > $inventory->quantity) {
                    return false;
                }

                $movement = [
                    'date' => Carbon::now(),
                    'amount' => $input['amount'],
                    'balance' => $inventory->quantity - $input['amount'],
                    'observation' => $input['observation'],
                    'inventory_id' => $inventory->id,
                    'motive_movement_id' => $motive_movement->id,
                    'user_id' => Auth::user()->id,
                    'orders_id' => $action
                ];

                Movement::create($movement);

                $inventory->quantity = $movement['balance'];
                $inventory->save();
                break;
            case 'ADJUSTMENT':
                $movement = [
                    'date' => Carbon::now(),
                    'amount' => 0,
                    'balance' => $inventory->quantity,
                    'observation' => $input['observation'],
                    'inventory_id' => $inventory->id,
                    'motive_movement_id' => $motive_movement->id,
                    'user_id' => Auth::user()->id,
                    'orders_id' => $action
                ];

                Movement::create($movement);

                $inventory->quantity = $movement['balance'];
                $inventory->save();
                break;
        }

        return true;
    }
}
