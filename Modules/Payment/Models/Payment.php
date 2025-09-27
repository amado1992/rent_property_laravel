<?php

namespace Modules\Payment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\PaymentFormat;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Contract\Models\Contract;
use Modules\Expense\Models\CurrencyExchangeRate;
use Modules\Expense\Models\Expense;
use Modules\Expense\Models\Mode;
use Modules\Invoice\Models\Invoice;

class Payment extends Model
{
    public $table = 'payments';

    public $appends = ['any_files', 'post_image', 'folder_path', 'mode_payment'];

    protected $fillable = [
        'folio',
        'date_created',
        'payment_term',
        'observation',
        'payment_formats_id',
        'url_file',
        'mode_id',
        'expiration_start_date',
        'expiration_end_date',
        'amount_money',
        'contracts_id',
        'branch_offices_id',
        'annexes_id',
        'paid_date',
        'payment_invoice_number',
        'amount_money_target_currency',
        'currency_exchange_rates_id',
        'projection_date',
        'projection_amount_money',
        'projection_amount_money_target_currency',
        'expenses_id',
        'folder_name',
        'was_projection'
    ];

    protected $casts = [
        'folio' => 'string',
        'date_created' => 'datetime',
        'payment_term' => 'integer',
        'observation' => 'string',
        'payment_formats_id' => 'integer',
        'url_file' => 'string',
        'mode_id' => 'integer',
        'expiration_start_date' => 'datetime',
        'expiration_end_date' => 'datetime',
        'amount_money' => 'decimal:2',
        'contracts_id' => 'integer',
        'branch_offices_id' => 'integer',
        'annexes_id' => 'integer',
        'paid_date' => 'datetime',
        'payment_invoice_number' => 'string',
        'amount_money_target_currency' => 'decimal:2',
        'currency_exchange_rates_id' => 'integer',
        'projection_date' => 'datetime',
        'projection_amount_money' => 'decimal:2',
        'projection_amount_money_target_currency' => 'decimal:2',
        'expenses_id' => 'integer',
        'folder_name' => 'string',
        'was_projection' => 'boolean'
    ];

    /**
     * Get the contract that owns the payment.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class, 'contracts_id');
    }

    /**
     * Get the company annex that owns the payment.
     */
    public function annex(): BelongsTo
    {
        return $this->belongsTo(CompanyAnnex::class, 'annexes_id');
    }

    /**
     * Get the payment format that owns the payments.
     */
    public function paymentFormat(): BelongsTo
    {
        return $this->belongsTo(PaymentFormat::class, 'payment_formats_id');
    }

    /**
     * Get the branch offices that belongs to the payment.
     */
    public function branchOffices(): BelongsTo
    {
        return $this->belongsTo(BranchOffice::class, 'branch_offices_id');
    }

    /**
     * Get the mode that belongs to the payment.
     */
    public function mode(): BelongsTo
    {
        return $this->belongsTo(Mode::class, 'mode_id');
    }

    /**
     * Get the currency exchange rate that owns the payment.
     */
    public function currencyExchangeRate(): BelongsTo
    {
        return $this->belongsTo(CurrencyExchangeRate::class, 'currency_exchange_rates_id');
    }

    /**
     * Get the expense that owns the payment.
     */
    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expenses_id');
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

    /**
     * The files that belong to the payment.
     */
    public function anyFiles(): HasMany
    {
        return $this->hasMany(AnyFile::class, 'payments_id');
    }

    public function getModePaymentAttribute(): array
    {
        $mode = $this->mode()->first();
        $array = [];
        if (!empty($mode)) {
            $array[] = [
                'mode_key' => $mode->key,
                'mode_name' => $mode->name
            ];
        }

        return $array;
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($row) {
            $row->folio = createUniqueCode('PG', $row->id, 4);
            $row->folder_name = 'payment_' . $row->folio . '_' . now()->format('Y-m-d');
            $row->save();
        });
    }
}
