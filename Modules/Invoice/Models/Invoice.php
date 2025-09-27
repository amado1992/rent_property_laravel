<?php

namespace Modules\Invoice\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\PaymentFormat;
use Modules\Contract\Models\Contract;

class Invoice extends Model
{
    public $table = 'invoices';

    protected $fillable = [
        'folio',
        'date_created',
        'payment_term',
        'observation',
        'contracts_id',
        'payment_formats_id',
        'branch_offices_id'
    ];

    protected $casts = [
        'folio' => 'string',
        'date_created' => 'datetime',
        'payment_term' => 'integer',
        'observation' => 'string',
        'contracts_id' => 'integer',
        'payment_formats_id' => 'integer',
        'branch_offices_id' => 'integer'
    ];

    /**
     * Get the contract that owns the invoice.
     */
    public function contract() {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    /**
     * Get the payment format that owns the invoice.
     */
    public function paymentFormat() {
        return $this->belongsTo(PaymentFormat::class, 'payment_formats_id');
    }

    /**
     * Get the branch offices that owns the invoice.
     */
    public function branchOffices(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * The invoice service that belong to the invoice.
     */
    public function invoiceService(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InvoiceService::class, 'invoices_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($row) {
            $row->folio = createUniqueCode('FT', $row->id, 4);
            $row->save();
        });
    }

}
