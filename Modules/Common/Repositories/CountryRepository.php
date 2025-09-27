<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\Country;
use App\Repositories\BaseRepository;

/**
 * Class CountryRepository
 * @package Modules\Common\Repositories
 * @version May 12, 2021, 6:30 pm UTC
 */
class CountryRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'phone_code',
        'iso_code'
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
        return Country::class;
    }

    public function getAllAllowed()
    {
        return Country::select('id', 'name', 'phone_code', 'iso_code')->get();
    }
}
