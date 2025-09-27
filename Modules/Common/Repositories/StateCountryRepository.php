<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\StateCountry;
use App\Repositories\BaseRepository;

/**
 * Class StateCountryRepository
 * @package Modules\Common\Repositories
 * @version May 12, 2021, 6:32 pm UTC
 */
class StateCountryRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'code',
        'name',
        'country_id'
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
        return StateCountry::class;
    }

    public function getAllAllowed()
    {
        return StateCountry::select('id', 'code', 'name', 'country_id')->get();
    }
}
