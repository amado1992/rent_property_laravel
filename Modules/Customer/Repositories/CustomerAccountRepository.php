<?php

namespace Modules\Customer\Repositories;

use Modules\Customer\Models\CustomerAccount;
use App\Repositories\BaseRepository;

/**
 * Class CustomerAccountRepository
 * @package Modules\Customer\Repositories
 * @version December 14, 2023, 3:27 pm CST
 */
class CustomerAccountRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'bank_name',
        'bank_rfc',
        'number_account',
        'active',
        'customer_id'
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
        return CustomerAccount::class;
    }

    public function filter($id, $filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = CustomerAccount::query();
        $query->where('customer_id', $id);

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->whereRaw("(bank_name like '%$val_search%'");
            $query->orWhereRaw("bank_rfc like '%$val_search%'");
            $query->orWhereRaw("number_account like '%$val_search%')");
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
        return CustomerAccount::create($input);
    }

    public function updateEntity($input, $id)
    {
        $customerAccount = CustomerAccount::find($id);
        $customerAccount->fill($input);
        $customerAccount->save();

        return $customerAccount;
    }

    public function changeStatus($id)
    {
        $customerAccount = CustomerAccount::find($id);
        $customerAccount->active = !$customerAccount->active;
        $customerAccount->save();

        return $customerAccount;
    }
}
