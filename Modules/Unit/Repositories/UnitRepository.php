<?php

namespace Modules\Unit\Repositories;
use Illuminate\Container\Container as Application;
use App\Repositories\BaseRepository;
use Modules\Unit\Models\Unit;

/**
 * Class Unit Repository
 */
class UnitRepository extends BaseRepository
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
        return Unit::class;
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
        $row = $this->model()::find($id);
        $row->fill($input);
        $row->save();

        return $row;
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
     * Filter
     */
    public function queryBuild($filter, $orderBy, $direction)
    {
        $query = $this->model()::query()->select('units.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query = $query->where('units.description', 'like', "%$val_search%")
                ->orWhere('units.name', 'like', "%$val_search%")
                ->orWhere('units.address', 'like', "%$val_search%");
        } else {
            foreach ($filter as $val) {
                $val[0] = 'units.' . $val[0];
                $filter_new[] = $val;
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function orderQueryBy($orderBy)
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'name':
                $name = 'units.name';
                break;
        }

        return $name;
    }
}

