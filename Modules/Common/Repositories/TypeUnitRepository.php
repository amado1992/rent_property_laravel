<?php

namespace Modules\Common\Repositories;

use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Common\Models\TypePropertie;
use Modules\Common\Models\TypeUnit;
use Modules\Proprietary\Models\Proprietary;
use Modules\Unit\Models\Unit;

/**
 * Class TypeProperty Repository
 */
class TypeUnitRepository extends BaseRepository
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    /**
     * @var array
     */
    protected $fieldSearchable = [];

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
        return TypeUnit::class;
    }

    /**
     * Create
     */
    public function createEntity($input)
    {
        return $this->model()::create($input);
    }

    /**
     * Update
     */
    public function updateEntity($input, $id)
    {
        $entity = $this->model()::find($id);
        $entity->fill($input);
        $entity->save();

        return $entity;
    }
    public function indexSearch($search): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->model()::query();

        if (!empty($search)) {
            $query->where('types_units.name', 'like', "%$search%")
                ->orWhere('types_units.description', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}

