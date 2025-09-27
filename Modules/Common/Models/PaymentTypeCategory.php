<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
class PaymentTypeCategory extends Model
{
    public $table = 'payment_type_categories';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];

    /**
     * Get the payment types for the payment type category.
     */
    public function paymentTypes() {
        return $this->hasMany(PaymentType::class, 'payment_type_categories_id');
    }
}
