<?php

namespace Modules\User\Repositories;

use App\Repositories\BaseRepository;
use Modules\User\Models\Role;

class RoleRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'guard_name'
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
        return Role::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Role::query();
        $query->whereNotIn('id', [1, 2]);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->where('name', 'like', "%$val_search%");
        } else {
            $filter_new = $filter;
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        $role = $this->create($input);

        $role->syncPermissions($input['permissions']);

        return $role;
    }

    public function updateEntity($input, $id)
    {
        $role = Role::find($id);
        $role->fill($input);
        $role->save();

        $role->syncPermissions($input['permissions']);

        return $role;
    }
}
