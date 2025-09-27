<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\PaymentMethod;
use App\Repositories\BaseRepository;

/**
 * Class PaymentMethodRepository
 * @package Modules\Common\Repositories
 * @version September 19, 2022, 4:41 pm CDT
*/
class PaymentMethodRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'key_sat',
        'description'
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
        return PaymentMethod::class;
    }

    public function getAllAllowed()
    {
        return PaymentMethod::select('id', 'key_sat', 'description')->get();
    }
}
