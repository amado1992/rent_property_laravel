<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\Location;
use App\Repositories\BaseRepository;

/**
 * Class LocationRepository
 * @package Modules\Common\Repositories
 * @version October 6, 2022, 4:21 pm CDT
*/
class LocationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'code',
        'state_code',
        'name'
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
        return Location::class;
    }

    /**
     * Searches for records by a specific field.
     */
    public function findByField($field, $value)
    {
        return $this->model->where($field, $value)->get();
    }


    /**
     * Searches for records matching multiple conditions.
     */
    public function findWhere(array $where)
    {
        $query = $this->model;

        foreach ($where as $field => $value) {
            $query = $query->where($field, $value);
        }

        return $query->get();
    }
}
