<?php

namespace Modules\Remission\Repositories;

use Modules\Remission\Models\RemissionProduct;
use App\Repositories\BaseRepository;

/**
 * Class RemissionProductRepository
 * @package Modules\Remission\Repositories
 * @version September 29, 2023, 10:37 am CDT
*/
class RemissionProductRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'description',
        'amount_piece',
        'amount_kilograms',
        'observations',
        'product_id',
        'remission_id'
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
        return RemissionProduct::class;
    }
}
