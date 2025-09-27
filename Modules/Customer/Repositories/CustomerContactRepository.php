<?php

namespace Modules\Customer\Repositories;

use Modules\Customer\Models\CustomerContact;
use App\Repositories\BaseRepository;

/**
 * Class CustomerContactRepository
 * @package Modules\Customer\Repositories
 * @version January 19, 2023, 9:07 am CST
*/
class CustomerContactRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'email',
        'phone',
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
        return CustomerContact::class;
    }
}
