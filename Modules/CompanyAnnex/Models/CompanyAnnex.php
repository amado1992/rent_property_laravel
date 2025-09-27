<?php

namespace Modules\CompanyAnnex\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Contract\Models\Company;
use Modules\Contract\Models\Contract;
use Modules\Payment\Models\Payment;

class CompanyAnnex extends Model
{
    public $table = 'annexes';
    public $appends = [];

    protected $fillable = [
        'date_created',
        'client_rental_price',
        'company_rental_price',
        'client_furniture_rental_price',
        'company_furniture_rental_price',
        'furniture_companies_id',
        'utility',
        'status_company_id',
        'payment_comments',
        'signed_seal',
        'contracts_id',
        'client_internet_rental_price',
        'internet_companies_id',
        'person_contracting_internet',
        'internet_service_account',
        'internet_service_comments'
    ];

    protected $casts = [
        'date_created' => 'datetime',
        'client_rental_price' => 'decimal:2',
        'company_rental_price' => 'decimal:2',
        'client_furniture_rental_price' => 'decimal:2',
        'company_furniture_rental_price' => 'decimal:2',
        'furniture_companies_id' => 'integer',
        'utility' => 'decimal:2',
        'status_company_id' => 'integer',
        'payment_comments' => 'string',
        'signed_seal' => 'boolean',
        'contracts_id' => 'integer',
        'client_internet_rental_price' => 'decimal:2',
        'internet_companies_id' => 'integer',
        'person_contracting_internet' => 'string',
        'internet_service_account' => 'string',
        'internet_service_comments' => 'string'
    ];

    /**
     * Get the contract that owns the company annex.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    /**
     * Get the company that owns the company annex.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'furniture_companies_id');
    }

    /**
     * Get the status company that owns the company annex.
     */
    public function statusCompany(): BelongsTo
    {
        return $this->belongsTo(StatusCompany::class, 'status_company_id');
    }

    /**
     * Get the payments for the company annex.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'annexes_id');
    }
}
