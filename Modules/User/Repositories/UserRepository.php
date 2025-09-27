<?php

namespace Modules\User\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Exceptions\TemporaryFileNotModelException;
use Modules\Common\Models\StoreFile;
use Modules\Common\Models\TemporaryFile;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use App\Repositories\BaseRepository;

/**
 * Class UserRepository
 * @package Modules\Common\Repositories
 * @version March 26, 2021, 4:42 am UTC
 */
class UserRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'last_name',
        'email',
        'phone',
        'language',
        'status'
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
        return User::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = User::query();
        $query->select('users.*');
        $query->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id');
        $query->where('model_has_roles.model_type', '=', 'Modules\User\Models\User');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->leftJoin('branch_offices', 'branch_offices.id', '=', 'users.branch_office_id');
            $query->where('branch_offices.name', 'like', "%$val_search%");
            $query->orWhereRaw("(concat(users.name, ' ', users.last_name) like '%$val_search%'");
            $query->orWhereRaw("users.phone like '%$val_search%'");
            $query->orWhereRaw("users.email like '%$val_search%')");
            $query->whereNotIn('model_has_roles.role_id', [1, 2]);
        } else {
            $exist_role_id = existFieldInFilter('role_id', $filter, $val_role_id);
            if ($exist_role_id) {
                foreach ($filter as $filterField => $val) {
                    if ($val[0] != 'role_id' && $val[0] != 'name') {
                        $filter_new[] = $val;
                    }
                }
                $query->where('model_has_roles.role_id', '=', $val_role_id);
            } else {
                $query->whereNotIn('model_has_roles.role_id', [1, 2]);
                foreach ($filter as $filterField => $val) {
                    if ($val[0] != 'name') {
                        $filter_new[] = $val;
                    }
                }
            }

            $exist_name = existFieldInFilter('name', $filter, $val_name);
            if ($exist_name)
                $query->whereRaw("(concat(users.name, ' ', users.last_name) like '%$val_name%')");
        }

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function createEntity($input)
    {
        $user = $this->create($input);

        $role = Role::findOrFail($input['role_id']);
        $user->assignRole($role->name);

        return $user;
    }

    public function updateEntity($input, $id)
    {
        $user = User::find($id);
        $user->fill($input);
        $user->save();

        if ($user->role->id != $input['role_id']) {
            $role = Role::findOrFail($user->role->id);
            $newRole = Role::findOrFail($input['role_id']);

            $user->removeRole($role);
            $user->assignRole($newRole->name);
        }

        return $user;
    }

    public function statusEntity($id)
    {
        $user = User::find($id);
        $user->status = ($user->status === 'Activo') ? 'Inactivo' : 'Activo';
        $user->save();

        return $user;
    }

    public function updateAccountEntity($input, $id)
    {
        $user = User::find($id);

        if ($input['temporary_file_id']) {
            $existFile = TemporaryFile::where('model', 'User')
                ->where('id', $input['temporary_file_id'])
                ->count();
            if ($existFile == 0)
                throw new TemporaryFileNotModelException();

            if ($user->file)
                $user->file->delete();

            $temporaryFile = TemporaryFile::findOrFail($input['temporary_file_id']);

            $newLocalization = 'users/' . $user->id . '/' . explode('/', $temporaryFile->url)[1];
            Storage::disk('public')->move($temporaryFile->url, $newLocalization);

            StoreFile::create([
                'url' => $newLocalization,
                'name' => $temporaryFile->name,
                'model_id' => $user->id,
                'model_type' => $user->getMorphClass()
            ]);
            $temporaryFile->delete();
        }

        $user->name = $input['name'];
        $user->last_name = $input['last_name'];
        $user->email = $input['email'];
        $user->phone = $input['phone'];
        $user->save();

        return $user;
    }

    /**
     * Filter user by salesperson or driver role.
     * @param $id
     * @param $name
     * @return Builder|Builder[]|Collection
     */
    public function usersByRole($id, $name)
    {
        $query = User::query()
            ->select('users.*')
            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', '=', 'Modules\User\Models\User');

        if (!empty($id)) {
            $query = $query->where('roles.id', '=', $id)
                ->select('users.id', 'users.name')
                ->get();
        }

        if (!empty($name)) {
            $query = $query->where('roles.name', '=', $name)
                ->select('users.id', 'users.name')
                ->get();
        }

        return $query;
    }

}
