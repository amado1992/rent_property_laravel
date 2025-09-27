<?php

namespace Modules\Common\Repositories;

use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Common\Models\TypePropertie;
use Modules\Proprietary\Models\Proprietary;

/**
 * Class TypeProperty Repository
 */
class TypePropertyRepository extends BaseRepository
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
        return Proprietary::class;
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
        $query = TypePropertie::query();

        if (!empty($search)) {
            $query->where('types_properties.name', 'like', "%$search%")
                ->orWhere('types_properties.description', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}

