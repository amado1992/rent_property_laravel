<?php

namespace Modules\Configuration\Repositories;

use Modules\Configuration\Models\AccountConfiguration;
use App\Repositories\BaseRepository;

/**
 * Class AccountConfigurationRepository
 * @package Modules\Configuration\Repositories
 * @version December 11, 2023, 3:22 pm CST
 */
class AccountConfigurationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'bank_name',
        'bank_rfc',
        'number_account',
        'active'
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
        return AccountConfiguration::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = AccountConfiguration::query();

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
        return AccountConfiguration::create($input);
    }

    public function updateEntity($input, $id)
    {
        $accountConfiguration = AccountConfiguration::find($id);
        $accountConfiguration->fill($input);
        $accountConfiguration->save();

        return $accountConfiguration;
    }

    public function changeStatus($id)
    {
        $accountConfiguration = AccountConfiguration::find($id);
        $accountConfiguration->active = !$accountConfiguration->active;
        $accountConfiguration->save();

        return $accountConfiguration;
    }
}
