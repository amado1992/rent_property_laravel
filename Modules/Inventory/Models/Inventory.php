<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Common\Models\BranchOffice;
use Modules\Product\Models\Product;

class Inventory extends Model
{
    public $table = 'inventories';

    protected $fillable = [
        'product_id',
        'branch_offices_id',
        'quantity',
        'sold',
        'given',
        'folio',
        'sales_price',
        'purchase_price',
        'revenues',
        'date_created',
        'user_created_id',
        'user_updated_id'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'branch_offices_id' => 'integer',
        'quantity' => 'integer',
        'sales_price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'revenues' => 'decimal:2',
        'folio' => 'string',
        'sold' => 'integer',
        'given' => 'integer',
        'date_created' => 'datetime:Y-m-d H:i:s',
        'user_created_id' => 'integer',
        'user_updated_id' => 'integer'
    ];

    /**
     * Get the branch offices that belongs to the inventory.
     */
    public function branchOffices(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * Get the product that belongs to the inventory.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class, 'inventory_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($inventory) {
            $inventory->folio = createUniqueCode('I', $inventory->id, 4);
            $inventory->save();
        });
    }
}
