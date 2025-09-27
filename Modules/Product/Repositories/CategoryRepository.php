<?php

namespace Modules\Product\Repositories;
use App\Repositories\BaseRepository;
use Modules\Product\Models\Category;

class CategoryRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model(): string
    {
        return Category::class;
    }

    public function getAllAllowed()
    {
        return Category::select('id', 'key', 'name')->get();
    }
}
