<?php

namespace Modules\Common\Repositories;

use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Common\Models\TypeLease;

/**
 * Class TypeLease Repository
 */
class TypeLeaseRepository extends BaseRepository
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
    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model(): string
    {
        return TypeLease::class;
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
        $search = urlencode($search);
        $query = TypeLease::query();

        if (!empty($search)) {
            $query->where('types_leases.name', 'like', "%$search%")
                ->orWhere('types_leases.description', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}

