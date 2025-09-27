<?php

namespace Modules\Contract\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\PaymentFormat;
use Modules\Common\Models\TypeLease;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Customer\Models\Customer;
use Modules\Expense\Models\Expense;
use Modules\Property\Models\Property;

class Contract extends Model
{
    public $table = 'contracts';
    public $appends = ['url_complete', 'lease_period', 'any_files', 'post_image', 'folder_path'];

    protected $fillable = [
        'folio',
        'date_created',
        'lease_start_date',
        'lease_end_date',
        'status',
        'rental_price',
        'payment_term',
        'url_file',
        'customers_id',
        'properties_id',
        'types_leases_id',
        'payment_formats_id',
        'deleted',
        'legal_policy',
        'percent',
        'fee',
        'fee_onetime',
        'total_initial_onetime_expense',
        'guarantee_deposit',
        'guarantee_deposit_proprietary',
        'include_first_payment_receipt',
        'total_services_products',
        'total_monthly_expense',
        'subtotal_monthly_expense_without_tax',
        'total_tax',
        'total_final_expense',
        'internet',
        'iva',
        'guarantee_deposit_fee',
        'rental_price_vat_included',
        'guarantee_deposit_vat_included',
        'guarantee_deposit_proprietary_vat_included',
        'legal_policy_vat_included',
        'template',
        'note',
        'will_renew',
        'use_custom_folio',
        'custom_folio',
        'surplus',
        'guarantee_deposit_percent',
        'total_guarantee_deposit',
        'total_guarantee_deposit_proprietary',
        'guarantee_deposit_proprietary_fee',
        'companies_id',
        'contract_no',
        'payment_lease_agreement_month_one',
        'payment_lease_agreement_each_month',
        'payment_comments',
        'signed_with_owner',
        'company_no',
        'mi_x',
        'folder_name'
    ];

    protected $casts = [
        'folio' => 'string',
        'date_created' => 'datetime',
        'lease_start_date' => 'datetime',
        'lease_end_date' => 'datetime',
        'status' => 'string',
        'rental_price' => 'decimal:2',
        'payment_term' => 'string',
        'url_file' => 'string',
        'customers_id' => 'integer',
        'properties_id' => 'integer',
        'types_leases_id' => 'integer',
        'payment_formats_id' => 'integer',
        'deleted' => 'boolean',
        'legal_policy' => 'decimal:2',
        'percent' => 'integer',
        'fee' => 'decimal:2',
        'fee_onetime' => 'decimal:2',
        'total_initial_onetime_expense' => 'decimal:2',
        'guarantee_deposit' => 'decimal:2',
        'guarantee_deposit_proprietary' => 'decimal:2',
        'include_first_payment_receipt' => 'boolean',
        'total_services_products' => 'decimal:2',
        'total_monthly_expense' => 'decimal:2',
        'subtotal_monthly_expense_without_tax' => 'decimal:2',
        'total_tax' => 'decimal:2',
        'total_final_expense' => 'decimal:2',
        'internet' => 'decimal:2',
        'iva' => 'decimal:2',
        'guarantee_deposit_fee' => 'decimal:2',
        'rental_price_vat_included' => 'decimal:2',
        'guarantee_deposit_vat_included' => 'decimal:2',
        'guarantee_deposit_proprietary_vat_included' => 'decimal:2',
        'legal_policy_vat_included' => 'decimal:2',
        'template' => 'string',
        'note' => 'string',
        'will_renew' => 'boolean',
        'use_custom_folio' => 'boolean',
        'custom_folio' => 'string',
        'surplus' => 'decimal:2',
        'guarantee_deposit_percent' => 'integer',
        'total_guarantee_deposit' => 'decimal:2',
        'total_guarantee_deposit_proprietary' => 'decimal:2',
        'guarantee_deposit_proprietary_fee' => 'decimal:2',
        'companies_id' => 'integer',
        'contract_no' => 'string',
        'payment_lease_agreement_month_one' => 'decimal:2',
        'payment_lease_agreement_each_month' => 'decimal:2',
        'payment_comments' => 'string',
        'signed_with_owner' => 'boolean',
        'company_no' => 'string',
        'mi_x' => 'string',
        'folder_name' => 'string'
    ];

    /**
     * Get the customer that owns the contract.
     */
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customers_id');
    }

    /**
     * Get the payment format that owns the contract.
     */
    public function paymentFormat(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PaymentFormat::class, 'payment_formats_id');
    }

    /**
     * Get the property that owns the contract.
     */
    public function property(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Property::class, 'properties_id');
    }

    /**
     * Get the types leases that owns the contract.
     */
    public function typesLeases(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(TypeLease::class, 'types_leases_id');
    }

    /**
     * The contract service product that belong to the contract.
     */
    public function contractServiceProduct(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ContractServiceProduct::class, 'contracts_id');
    }

    /**
     * The expenses that belong to the contract.
     */
    public function expenses(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Expense::class, 'contracts_id');
    }

    /**
     * Get the company that owns the contract.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'companies_id');
    }

    /**
     * The files that belong to the contract.
     */
    public function anyFiles(): HasMany
    {
        return $this->hasMany(AnyFile::class, 'contracts_id');
    }

    public function getUrlCompleteAttribute(): array
    {
        if (empty($this->url_file)) {
            return [];
        }

        $files = [];
        $urlsArray = explode(',', $this->url_file);

        foreach ($urlsArray as $url) {
            $files[] = [
                'url_complete' => Storage::disk('public')->url($url),
                'name' => basename($url)
            ];
        }

        return $files;
    }

    /**
     * Get the annex associated with the contract.
     */

    public function annex()
    {
        return $this->hasOne(CompanyAnnex::class, 'contracts_id');
    }

    public function getLeasePeriodAttribute(): string
    {
        $start = !empty($this->lease_start_date) ? ucfirst(Carbon::parse($this->lease_start_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        $end = !empty($this->lease_end_date) ? ucfirst(Carbon::parse($this->lease_end_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        return "$start – $end";
    }

    public function getAnyFilesAttribute(): array
    {
        $files = [];

        foreach ($this->anyFiles()->get() as $file) {
            $files[] = [
                'id' => $file->id,
                'url_complete' => Storage::disk('public')->url($file->url),
                'name' => $file->name,
                'url' => $file->url,
                'mime_type' => $file->mime_type,
                'folder_name' => $file->folder_name,
                'post_image' => (boolean)$file->post_image
            ];
        }

        return $files;
    }

    public function getFolderPathAttribute(): string
    {
        $file = $this->anyFiles()->first();
        if (!empty($file)) {
            $directory = dirname($file->url);
            return config('app.url') . Storage::url($directory);
        }

        return "";
    }

    public function getPostImageAttribute(): string
    {
        $file = $this->anyFiles()->where('post_image', '=', true)->first();

        if (!empty($file)) {
            return Storage::disk('public')->url($file->url);
        }

        return "";
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($row) {
        });
    }
}
