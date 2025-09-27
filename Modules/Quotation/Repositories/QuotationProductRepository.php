<?php

namespace Modules\Quotation\Repositories;

use Modules\Quotation\Models\QuotationProduct;
use App\Repositories\BaseRepository;

/**
 * Class QuotationProductRepository
 * @package Modules\Quotation\Repositories
 * @version December 8, 2022, 3:15 pm CST
*/
class QuotationProductRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'description',
        'text_long',
        'amount_piece',
        'amount_kilograms',
        'percent',
        'price',
        'discount',
        'discount_applied',
        'vat',
        'subtotal',
        'vat_applied',
        'total',
        'observations',
        'product_id',
        'quotation_id'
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
        return QuotationProduct::class;
    }
}
