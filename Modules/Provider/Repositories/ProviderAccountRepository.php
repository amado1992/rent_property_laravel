<?php

namespace Modules\Provider\Repositories;

use Modules\Provider\Models\ProviderAccount;
use App\Repositories\BaseRepository;

/**
 * Class ProviderAccountRepository
 * @package Modules\Provider\Repositories
 * @version December 14, 2023, 3:27 pm CST
 */
class ProviderAccountRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'bank_name',
        'bank_rfc',
        'number_account',
        'active',
        'provider_id'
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
        return ProviderAccount::class;
    }

    public function filter($id, $filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = ProviderAccount::query();
        $query->where('provider_id', $id);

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
        return ProviderAccount::create($input);
    }

    public function updateEntity($input, $id)
    {
        $providerAccount = ProviderAccount::find($id);
        $providerAccount->fill($input);
        $providerAccount->save();

        return $providerAccount;
    }

    public function changeStatus($id)
    {
        $providerAccount = ProviderAccount::find($id);
        $providerAccount->active = !$providerAccount->active;
        $providerAccount->save();

        return $providerAccount;
    }
}
