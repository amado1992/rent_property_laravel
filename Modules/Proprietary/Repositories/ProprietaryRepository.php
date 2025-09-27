<?php

namespace Modules\Proprietary\Repositories;

use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Proprietary\Models\Proprietary;

/**
 * Class Proprietary Repository
 */
class ProprietaryRepository extends BaseRepository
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

    /**
     * @param array $filter
     * @param string $orderBy
     * @param string $direction
     * @param int $paginate
     * @return mixed
     */
    public function filter(array $filter = [], string $orderBy = 'created_at', string $direction = 'ASC', int $paginate = 10)
    {
        $query = $this->queryBuild($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    /**
     * Query build
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = $this->model()::query()->select('proprietors.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = urldecode($val_search);
            $val_search = trim($val_search);

            $query = $query->where('proprietors.name', 'like', "%$val_search%")
                ->orWhere('proprietors.last_name', 'like', "%$val_search%")
                ->orWhere('proprietors.identity_document', 'like', "%$val_search%")
                ->orWhere('proprietors.reason_social', 'like', "%$val_search%")
                ->orWhere('proprietors.email', 'like', "%$val_search%")
                ->orWhere('proprietors.cellphone', 'like', "%$val_search%")
                ->orWhere('proprietors.phone', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'proprietors.' . $val[0];
                $filter_new[] = $val;
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function orderQueryBy($orderBy): string
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'name':
                $name = 'proprietors.name';
                break;
        }

        return $name;
    }

    public function indexSearch($search)
    {
        $query = Proprietary::query();

        if (!empty($search)) {
            $query->where('proprietors.reason_social', 'like', "%$search%")
                ->orWhere('proprietors.email', 'like', "%$search%")
                ->orWhere('proprietors.cellphone', 'like', "%$search%")
                ->orWhere('proprietors.phone', 'like', "%$search%")
                ->orWhere('proprietors.contact_name', 'like', "%$search%")
                ->orWhere('proprietors.contact_email', 'like', "%$search%")
                ->orWhere('proprietors.contact_email', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}

