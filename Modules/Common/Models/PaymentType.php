<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
class PaymentType extends Model
{
    public $table = 'payment_types';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];

    /**
     * Get the payment type category that owns the payment type.
     */
    public function paymentTypeCategory() {
        return $this->belongsTo(PaymentTypeCategory::class, 'payment_type_categories_id');
    }
}
