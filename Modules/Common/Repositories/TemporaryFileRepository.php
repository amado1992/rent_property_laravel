<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\TemporaryFile;
use App\Repositories\BaseRepository;

/**
 * Class TemporaryFileRepository
 * @package Modules\Common\Repositories
 * @version May 3, 2021, 8:40 pm UTC
*/
class TemporaryFileRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'url',
        'name',
        'model'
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
        return TemporaryFile::class;
    }
}
