<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\Municipality;
use App\Repositories\BaseRepository;

/**
 * Class MunicipalityRepository
 * @package Modules\Common\Repositories
 * @version October 6, 2022, 3:57 pm CDT
*/
class MunicipalityRepository extends BaseRepository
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
        return Municipality::class;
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
