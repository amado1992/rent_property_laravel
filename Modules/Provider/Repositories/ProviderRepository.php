<?php

namespace Modules\Provider\Repositories;

use Modules\Provider\Models\Provider;
use App\Repositories\BaseRepository;

/**
 * Class ProviderRepository
 * @package Modules\Provider\Repositories
 * @version September 28, 2022, 1:30 pm CDT
 */
class ProviderRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'reason_social',
        'rfc',
        'email',
        'cellphone',
        'phone',
        'street',
        'interior_number',
        'exterior_number',
        'payment_term',
        'contact_name',
        'contact_email',
        'contact_phone',
        'fiscal_regimen_id',
        'use_cfdi_id',
        'payment_method_id',
        'payment_format_id',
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
        return Provider::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Provider::query();

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->select('providers.*');
            $query->join('fiscal_regimens', 'fiscal_regimens.id', '=', 'providers.fiscal_regimen_id');
            $query->join('use_cfdis', 'use_cfdis.id', '=', 'providers.use_cfdi_id');
            $query->leftJoin('payment_methods', 'payment_methods.id', '=', 'providers.payment_method_id');
            $query->leftJoin('payment_formats', 'payment_formats.id', '=', 'providers.payment_format_id');
            $query->leftJoin('states_countries', 'states_countries.id', '=', 'providers.state_country_id');
            $query->whereRaw("(providers.reason_social like '%$val_search%'");
            $query->orWhereRaw("providers.rfc like '%$val_search%'");
            $query->orWhereRaw("providers.email like '%$val_search%'");
            $query->orWhereRaw("providers.cellphone like '%$val_search%'");
            $query->orWhereRaw("providers.phone like '%$val_search%'");
            $query->orWhereRaw("providers.street like '%$val_search%'");
            $query->orWhereRaw("providers.interior_number like '%$val_search%'");
            $query->orWhereRaw("providers.exterior_number like '%$val_search%'");
            $query->orWhereRaw("providers.payment_term like '%$val_search%'");
            $query->orWhereRaw("providers.contact_name like '%$val_search%'");
            $query->orWhereRaw("providers.contact_email like '%$val_search%'");
            $query->orWhereRaw("providers.contact_phone like '%$val_search%'");
            $query->orWhereRaw("fiscal_regimens.description like '%$val_search%'");
            $query->orWhereRaw("use_cfdis.description like '%$val_search%'");
            $query->orWhereRaw("payment_methods.description like '%$val_search%'");
            $query->orWhereRaw("payment_formats.description like '%$val_search%'");
            $query->orWhereRaw("states_countries.name like '%$val_search%')");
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
        return Provider::create($input);
    }

    public function updateEntity($input, $id)
    {
        $provider = Provider::find($id);
        $provider->fill($input);
        $provider->save();

        return $provider;
    }

    public function indexSearch($search): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->model()::query();

        if (!empty($search)) {
            $search = urldecode($search);
            $query->where('providers.reason_social', 'like', "%$search%")
                ->orWhere('providers.email', 'like', "%$search%")
                ->orWhere('providers.cellphone', 'like', "%$search%")
                ->orWhere('providers.contact_name', 'like', "%$search%");
        }

        return $query->paginate(10);
    }
}
