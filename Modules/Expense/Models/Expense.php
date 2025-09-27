<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Common\Models\BranchOffice;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Contract\Models\Contract;
use Modules\Payment\Models\Payment;
use Modules\Product\Models\Product;
use Modules\Provider\Models\Provider;

class Expense extends Model
{
    public $table = 'expenses';

    public $appends = [];

    protected $fillable = [
        'folio',
        'date_created',
        'amount_money',
        'amount_money_target_currency',
        'contracts_id',
        'branch_offices_id',
        'products_id',
        'providers_id',
        'observation',
        'operation_type_id',
        'iva_base_currency',
        'iva_target_currency',
        'total_base_currency',
        'total_target_currency',
        'fee_base_currency',
        'fee_target_currency',
        'percent',
        'currency_exchange_rates_id',
        'price_with_vat',
        'price_with_vat_and_fee',
        'isProjection',
        'annexes_id',
        'fee_onetime',
        'total_initial_onetime_expense'
    ];

    protected $casts = [
        'folio' => 'string',
        'date_created' => 'datetime',
        'amount_money' => 'decimal:2',
        'amount_money_target_currency' => 'decimal:2',
        'contracts_id' => 'integer',
        'branch_offices_id' => 'integer',
        'products_id' => 'integer',
        'providers_id' => 'integer',
        'observation' => 'string',
        'operation_type_id' => 'string',
        'iva_base_currency' => 'decimal:2',
        'iva_target_currency' => 'decimal:2',
        'total_base_currency' => 'decimal:2',
        'total_target_currency' => 'decimal:2',
        'fee_base_currency' => 'decimal:2',
        'fee_target_currency' => 'decimal:2',
        'percent' => 'decimal:2',
        'currency_exchange_rates_id' => 'integer',
        'price_with_vat' => 'decimal:2',
        'price_with_vat_and_fee' => 'decimal:2',
        'isProjection' => 'boolean',
        'annexes_id' => 'integer',
        'fee_onetime' => 'decimal:2',
        'total_initial_onetime_expense' => 'decimal:2'
    ];

    /**
     * Get the contract that owns the expense.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    /**
     * Get the annex that owns the expense.
     */
    public function annex(): BelongsTo
    {
        return $this->belongsTo(CompanyAnnex::class, 'annexes_id');
    }

    /**
     * Get the provider that owns the expense.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class, 'providers_id');
    }

    /**
     * Get the branch offices that belongs to the expense.
     */
    public function branchOffices(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * Get the product that owns the expense.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'products_id');
    }

    /**
     * Get the operation type that owns the expense.
     */
    public function operationType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'operation_type_id');
    }

    /**
     * Get the mode that owns the expense.
     */
    public function mode(): BelongsTo
    {
        return $this->belongsTo(Mode::class, 'mode_id');
    }

    /**
     * Get the currency exchange rate that owns the expense.
     */
    public function currencyExchangeRate(): BelongsTo
    {
        return $this->belongsTo(CurrencyExchangeRate::class, 'currency_exchange_rates_id');
    }

    /**
     * Get the payment associated with the expense.
     */

    public function payment()
    {
        return $this->hasOne(Payment::class, 'expenses_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($row) {
            $row->folio = createUniqueCode('OP', $row->id, 4);
            $row->save();
        });
    }
}
