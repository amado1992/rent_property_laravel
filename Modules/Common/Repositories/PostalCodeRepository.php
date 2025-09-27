<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\PostalCode;
use App\Repositories\BaseRepository;

/**
 * Class PostalCodeRepository
 * @package Modules\Common\Repositories
 * @version October 7, 2022, 11:27 am CDT
 */
class PostalCodeRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'code',
        'state_code',
        'municipality_code',
        'location_code'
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
        return PostalCode::class;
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
