<?php

namespace Modules\Purchase\Repositories;

use Modules\Purchase\Models\PurchaseProduct;
use App\Repositories\BaseRepository;

/**
 * Class PurchaseProductRepository
 * @package Modules\Purchase\Repositories
 * @version June 11, 2021, 7:45 pm UTC
*/
class PurchaseProductRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'description',
        'amount_piece',
        'amount_kilograms',
        'price',
        'discount',
        'discount_applied',
        'vat',
        'subtotal',
        'vat_applied',
        'total',
        'observations',
        'amount_piece_received',
        'amount_kilograms_received',
        'subtotal_received',
        'vat_applied_received',
        'total_received',
        'observations_received',
        'product_id',
        'provider_id',
        'purchase_id',
        'reception_id'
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
        return PurchaseProduct::class;
    }
}
