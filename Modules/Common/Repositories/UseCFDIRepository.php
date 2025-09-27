<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\UseCFDI;
use App\Repositories\BaseRepository;

/**
 * Class UseCFDIRepository
 * @package Modules\Common\Repositories
 * @version October 12, 2022, 3:48 pm CDT
*/
class UseCFDIRepository extends BaseRepository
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
        return UseCFDI::class;
    }

    public function getAllAllowed()
    {
        return UseCFDI::select('id', 'key_sat', 'description')->get();
    }
}
