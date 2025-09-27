<?php

namespace Modules\Customer\Repositories;

use Illuminate\Support\Facades\DB;
use Modules\Customer\Models\Customer;
use App\Repositories\BaseRepository;
use Modules\Order\Models\Order;

/**
 * Class CustomerRepository
 * @package Modules\Customer\Repositories
 * @version April 30, 2021, 2:51 pm UTC
 */
class CustomerRepository extends BaseRepository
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
        return Customer::class;
    }

    public function indexSearch($search)
    {
        $query = Customer::query();
        $query->whereRaw("reason_social like '%$search%'");
        return $query->get();
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Customer::query()->select('customers.*');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $val_search = trim($val_search);

            $query->where('customers.reason_social', 'like', "%$val_search%")
                ->orWhere('customers.email', 'like', "%$val_search%")
                ->orWhere('customers.phone', 'like', "%$val_search%")
                ->orWhere('customers.cellphone', 'like', "%$val_search%");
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
        return Customer::create($input);
    }

    public function updateEntity($input, $id)
    {
        $customer = Customer::find($id);
        $customer->fill($input);
        $customer->save();

        return $customer;
    }
}
