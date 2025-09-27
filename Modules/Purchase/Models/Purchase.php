<?php

namespace Modules\Purchase\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as Model;
use Modules\Common\Models\Bill;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\PaymentFormat;
use Modules\Provider\Models\Provider;
use Modules\Quotation\Models\Quotation;
use Modules\User\Models\User;

/**
 * @OA\Schema (
 *      schema="CreatePurchase",
 *      required={"date", "ticket_type", "currency", "payment_way", "payment_date", "discount_applied", "subtotal",
 *                "vat_applied", "total", "provider_id", "branch_office_id", "payment_format_id",
 *                "user_employee_id", "user_authorize_id", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="ticket_type",
 *          description="ticket_type",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="currency",
 *          description="currency",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_way",
 *          description="payment_way",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_date",
 *          description="payment_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="discount_applied",
 *          description="discount_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal",
 *          description="subtotal",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="provider_id",
 *          description="provider_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_employee_id",
 *          description="user_employee_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_authorize_id",
 *          description="user_authorize_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/CreatePurchaseProduct")
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdatePurchase",
 *      required={"date", "ticket_type", "currency", "payment_way", "payment_date", "discount_applied", "subtotal",
 *                "vat_applied", "total", "provider_id", "branch_office_id", "payment_format_id",
 *                "user_employee_id", "user_authorize_id", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="ticket_type",
 *          description="ticket_type",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="currency",
 *          description="currency",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_way",
 *          description="payment_way",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_date",
 *          description="payment_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="discount_applied",
 *          description="discount_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal",
 *          description="subtotal",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="provider_id",
 *          description="provider_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_employee_id",
 *          description="user_employee_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="user_authorize_id",
 *          description="user_authorize_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/UpdatePurchaseProduct")
 *      )
 * )
 */
class Purchase extends Model
{
    public $table = 'purchases';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'date',
        'ticket_type',
        'currency',
        'payment_way',
        'payment_date',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'total',
        'total_paid',
        'payment_status',
        'status',
        'observations',
        'branch_office_id',
        'quotation_id',
        'payment_format_id',
        'provider_id',
        'user_employee_id',
        'user_authorize_id',
        'bill_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'date' => 'date',
        'ticket_type' => 'string',
        'currency' => 'string',
        'payment_way' => 'string',
        'payment_date' => 'date',
        'discount_applied' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat_applied' => 'decimal:2',
        'total' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'payment_status' => 'string',
        'status' => 'string',
        'observations' => 'string',
        'branch_office_id' => 'integer',
        'quotation_id' => 'integer',
        'payment_format_id' => 'integer',
        'provider_id' => 'integer',
        'user_employee_id' => 'integer',
        'user_authorize_id' => 'integer',
        'bill_id' => 'integer'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'date' => 'required',
                'ticket_type' => 'required|in:COMPRA,INSUMOS SERVICIOS,OTROS',
                'currency' => 'required|in:PESOS_MXN,DOLARES',
                'payment_way' => 'required|in:CONTADO,CRÉDITO',
                'payment_date' => 'present|nullable',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'provider_id' => 'required|exists:providers,id',
                'branch_office_id' => 'required|exists:branch_offices,id',
                'payment_format_id' => 'present|nullable|exists:payment_formats,id',
                'user_employee_id' => 'required|exists:users,id',
                'user_authorize_id' => 'required|exists:users,id',
                'products' => 'required',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.price' => 'required',
                'products.*.discount' => 'required',
                'products.*.discount_applied' => 'required',
                'products.*.vat' => 'required',
                'products.*.subtotal' => 'required',
                'products.*.vat_applied' => 'required',
                'products.*.total' => 'required',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.provider_id' => 'required|exists:providers,id'
            ];
        } else {
            return [
                'date' => 'required',
                'ticket_type' => 'required|in:COMPRA,INSUMOS SERVICIOS,OTROS',
                'currency' => 'required|in:PESOS_MXN,DOLARES',
                'payment_way' => 'required|in:CONTADO,CRÉDITO',
                'payment_date' => 'present|nullable',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'provider_id' => 'required|exists:providers,id',
                'branch_office_id' => 'required|exists:branch_offices,id',
                'payment_format_id' => 'present|nullable|exists:payment_formats,id',
                'user_employee_id' => 'required|exists:users,id',
                'user_authorize_id' => 'required|exists:users,id',
                'products' => 'required',
                'products.*.id' => 'present|nullable|exists:purchase_products,id',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.price' => 'required',
                'products.*.discount' => 'required',
                'products.*.discount_applied' => 'required',
                'products.*.vat' => 'required',
                'products.*.subtotal' => 'required',
                'products.*.vat_applied' => 'required',
                'products.*.total' => 'required',
                'products.*.product_id' => 'required|exists:products,id',
                'products.*.provider_id' => 'required|exists:providers,id'
            ];
        }
    }

    public function getDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function getPaymentDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function branchOffice()
    {
        return $this->belongsTo(BranchOffice::class, 'branch_office_id');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function paymentFormat()
    {
        return $this->belongsTo(PaymentFormat::class, 'payment_format_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    public function userEmployee()
    {
        return $this->belongsTo(User::class, 'user_employee_id');
    }

    public function userAuthorize()
    {
        return $this->belongsTo(User::class, 'user_authorize_id');
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class, 'bill_id');
    }

    public function products()
    {
        return $this->hasMany(PurchaseProduct::class, 'purchase_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($purchase) {
            $branchOffice = $purchase->branchOffice;
            $last_purchase = $branchOffice->purchases()
                ->whereNotNull('number')
                ->get()
                ->last();

            $start = 'C' . $branchOffice->serial;
            $id = 1;
            if ($last_purchase) {
                $number = explode("-", $last_purchase->number)[1];
                $id = ($number * 1) + 1;
            }

            $purchase->number = createUniqueCode($start, $id);
            $purchase->save();
        });
    }
}
