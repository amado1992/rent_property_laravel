<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\Bill;
use App\Repositories\BaseRepository;

/**
 * Class BillRepository
 * @package Modules\Common\Repositories
 * @version January 25, 2023, 11:30 am CST
*/
class BillRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name_bank',
        'number',
        'clabe'
    ];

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
        return Bill::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Bill::query();

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->whereRaw("(name_bank like '%$val_search%'");
            $query->orWhereRaw("number like '%$val_search%'");
            $query->orWhereRaw("clabe like '%$val_search%')");
        } else {
            foreach ($filter as $filterField => $val) {
                $filter_new[] = $val;
            }
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        return Bill::create($input);
    }

    public function updateEntity($input, $id)
    {
        $bill = Bill::find($id);
        $bill->fill($input);
        $bill->save();

        return $bill;
    }
}
