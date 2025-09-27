<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyExchangeRate extends Model
{
    public $table = 'currency_exchange_rates';

    protected $fillable = [
        'base_currency',
        'target_currency',
        'rate',
        'date'
    ];

    protected $casts = [
        'date' => 'date',
        'rate' => 'decimal:6'
    ];
}
