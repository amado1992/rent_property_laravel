<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\FiscalRegimen;
use App\Repositories\BaseRepository;

/**
 * Class FiscalRegimenRepository
 * @package Modules\Common\Repositories
 * @version September 19, 2022, 5:09 pm CDT
*/
class FiscalRegimenRepository extends BaseRepository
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
        return FiscalRegimen::class;
    }

    public function getAllAllowed()
    {
        return FiscalRegimen::select('id', 'key_sat', 'description')->get();
    }
}
