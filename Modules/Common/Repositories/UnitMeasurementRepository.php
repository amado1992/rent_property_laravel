<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\UnitMeasurement;
use App\Repositories\BaseRepository;

/**
 * Class UnitMeasurementRepository
 * @package Modules\Common\Repositories
 * @version May 31, 2021, 2:19 pm UTC
 */
class UnitMeasurementRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'key_sat',
        'description'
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
        return UnitMeasurement::class;
    }

    public function getAllAllowed()
    {
        return UnitMeasurement::select('id', 'key_sat', 'description')->get();
    }
}
