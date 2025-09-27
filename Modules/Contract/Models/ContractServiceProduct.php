<?php

namespace Modules\Contract\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;

class ContractServiceProduct extends Model
{
    public $table = 'contract_services_products';

    protected $fillable = [
        'contracts_id',
        'products_id',
        'price',
        'amount',
        'tax',
        'total',
        'date_created'
    ];

    protected $casts = [
        'contracts_id' => 'integer',
        'products_id' => 'integer',
        'price' => 'decimal:2',
        'amount' => 'integer',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'date_created' => 'datetime'
    ];

    /**
     * Get the product that owns the contract service product.
     */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class, 'products_id');
    }
}
