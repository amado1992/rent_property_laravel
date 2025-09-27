<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\StoreFile;
use App\Repositories\BaseRepository;

/**
 * Class StoreFileRepository
 * @package Modules\Common\Repositories
 * @version May 4, 2021, 7:54 pm UTC
*/
class StoreFileRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'url',
        'name',
        'model_id',
        'model_type'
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
        return StoreFile::class;
    }
}
