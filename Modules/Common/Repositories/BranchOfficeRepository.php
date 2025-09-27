<?php

namespace Modules\Common\Repositories;

use Illuminate\Support\Facades\Auth;
use Modules\Common\Models\BranchOffice;
use App\Repositories\BaseRepository;

/**
 * Class BranchOfficeRepository
 * @package Modules\Common\Repositories
 * @version June 28, 2021, 3:45 pm UTC
*/
class BranchOfficeRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'name',
        'serial',
        'email',
        'phone',
        'whatsapp',
        'street',
        'exterior_number',
        'interior_number',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id'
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
        return BranchOffice::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = BranchOffice::query();

        $user = Auth::user();
        if ($user->role->name !== 'Super Administrador' && $user->role->name !== 'Administrador') {
            $query->where('id', $user->branchOffice->id);
        }

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->whereRaw("(number like '%$val_search%'");
            $query->orWhereRaw("name like '%$val_search%'");
            $query->orWhereRaw("serial like '%$val_search%'");
            $query->orWhereRaw("email like '%$val_search%'");
            $query->orWhereRaw("phone like '%$val_search%'");
            $query->orWhereRaw("whatsapp like '%$val_search%')");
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
        return BranchOffice::create($input);
    }

    public function updateEntity($input, $id)
    {
        $branchOffice = BranchOffice::find($id);
        $branchOffice->fill($input);
        $branchOffice->save();

        return $branchOffice;
    }
}
