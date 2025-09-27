<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\Catalogue;
use App\Repositories\BaseRepository;

/**
 * Class CatalogueRepository
 * @package Modules\Common\Repositories
 * @version May 31, 2021, 2:20 pm UTC
*/
class CatalogueRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'key_sat',
        'description',
        'is_dangerous_material'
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
        return Catalogue::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Catalogue::query();

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->whereRaw("(key_sat like '%$val_search%'");
            $query->orWhereRaw("description like '%$val_search%')");
        } else {
            foreach ($filter as $filterField => $val) {
                $filter_new[] = $val;
            }
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        return Catalogue::create($input);
    }

    public function updateEntity($input, $id)
    {
        $catalogue = Catalogue::find($id);
        $catalogue->fill($input);
        $catalogue->save();

        return $catalogue;
    }
}
