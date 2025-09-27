<?php

namespace Modules\Invoice\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Product;

class InvoiceService extends Model
{
    public $table = 'invoice_service';

    protected $fillable = [
        'invoices_id',
        'products_id',
        'quantity',
        'total_quantity',
        'revenues',
        'total_revenues',
        'sales_price',
        'date_created'
    ];

    protected $casts = [
        'invoices_id',
        'product_id',
        'quantity',
        'total_quantity',
        'revenues',
        'total_revenues',
        'sales_price',
        'date_created'
    ];

    /**
     * Get the invoice that owns the invoice service.
     */
    public function invoice(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoices_id');
    }

    /**
     * Get the product that owns the invoice service.
     */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class, 'products_id');
    }
}
