<?php

namespace Modules\Common\Repositories;

use Modules\Common\Models\PaymentFormat;
use App\Repositories\BaseRepository;

/**
 * Class PaymentFormatRepository
 * @package Modules\Common\Repositories
 * @version June 11, 2021, 7:18 pm UTC
*/
class PaymentFormatRepository extends BaseRepository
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
        return PaymentFormat::class;
    }

    public function getAllAllowed()
    {
        return PaymentFormat::select('id', 'key_sat', 'description')->get();
    }
}
