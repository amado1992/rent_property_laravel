<?php

namespace Modules\Quotation\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Common\Models\BranchOffice;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerContact;
use Modules\Invoice\Models\Invoice;
use Modules\Purchase\Models\Purchase;

/**
 * @OA\Schema (
 *      schema="CreateQuotation",
 *      required={"creation_date", "expiration_date", "seller", "total_amount_piece", "total_amount_kilograms",
 *                "discount_applied", "subtotal", "vat_applied", "retention", "total", "branch_office_id",
 *                "customer_id", "customer_contact_id", "products"},
 *      @OA\Property (
 *          property="creation_date",
 *          description="creation_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="expiration_date",
 *          description="expiration_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="project",
 *          description="project",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="seller",
 *          description="seller",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="status",
 *          description="status",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="total_amount_piece",
 *          description="total_amount_piece",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="total_amount_kilograms",
 *          description="total_amount_kilograms",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="discount_applied",
 *          description="discount_applied",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="subtotal",
 *          description="subtotal",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="retention",
 *          description="retention",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="notes",
 *          description="notes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="customer_id",
 *          description="customer_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="customer_contact_id",
 *          description="customer_contact_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/CreateQuotationProduct")
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateQuotation",
 *      required={"creation_date", "expiration_date", "seller", "total_amount_piece", "total_amount_kilograms",
 *                "discount_applied", "subtotal", "vat_applied", "retention", "total", "branch_office_id",
 *                "customer_id", "customer_contact_id", "products"},
 *      @OA\Property (
 *          property="creation_date",
 *          description="creation_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="expiration_date",
 *          description="expiration_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="project",
 *          description="project",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="seller",
 *          description="seller",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="status",
 *          description="status",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="total_amount_piece",
 *          description="total_amount_piece",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="total_amount_kilograms",
 *          description="total_amount_kilograms",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="discount_applied",
 *          description="discount_applied",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="subtotal",
 *          description="subtotal",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="retention",
 *          description="retention",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="notes",
 *          description="notes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="branch_office_id",
 *          description="branch_office_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="customer_id",
 *          description="customer_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="customer_contact_id",
 *          description="customer_contact_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/UpdateQuotationProduct")
 *      )
 * )
 */
class Quotation extends Model
{
    use SoftDeletes;

    public $table = 'quotations';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'creation_date',
        'expiration_date',
        'project',
        'seller',
        'status',
        'total_amount_piece',
        'total_amount_kilograms',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'retention',
        'total',
        'notes',
        'observations',
        'branch_office_id',
        'customer_id',
        'customer_contact_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'creation_date' => 'date',
        'expiration_date' => 'date',
        'project' => 'string',
        'seller' => 'string',
        'status' => 'string',
        'total_amount_piece' => 'decimal:2',
        'total_amount_kilograms' => 'decimal:2',
        'discount_applied' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat_applied' => 'decimal:2',
        'retention' => 'decimal:2',
        'total' => 'decimal:2',
        'notes' => 'string',
        'observations' => 'string',
        'branch_office_id' => 'integer',
        'customer_id' => 'integer',
        'customer_contact_id' => 'integer'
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
                'creation_date' => 'required',
                'expiration_date' => 'required',
                'seller' => 'required',
                'total_amount_piece' => 'required',
                'total_amount_kilograms' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'retention' => 'required',
                'total' => 'required',
                'branch_office_id' => 'required|exists:branch_offices,id',
                'customer_id' => 'required|exists:customers,id',
                'customer_contact_id' => 'present|nullable|exists:customer_contacts,id',
                'products' => 'present|nullable',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.price' => 'required',
                'products.*.discount' => 'required',
                'products.*.discount_applied' => 'required',
                'products.*.subtotal' => 'required',
                'products.*.vat' => 'required',
                'products.*.vat_applied' => 'required',
                'products.*.total' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        } else {
            return [
                'creation_date' => 'required',
                'expiration_date' => 'required',
                'seller' => 'required',
                'total_amount_piece' => 'required',
                'total_amount_kilograms' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'retention' => 'required',
                'total' => 'required',
                'branch_office_id' => 'required|exists:branch_offices,id',
                'customer_id' => 'required|exists:customers,id',
                'customer_contact_id' => 'present|nullable|exists:customer_contacts,id',
                'products' => 'present|nullable',
                'products.*.id' => 'present|nullable|exists:quotation_products,id',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.price' => 'required',
                'products.*.discount' => 'required',
                'products.*.discount_applied' => 'required',
                'products.*.subtotal' => 'required',
                'products.*.vat' => 'required',
                'products.*.vat_applied' => 'required',
                'products.*.total' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        }
    }

    public function getCreationDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function getExpirationDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function branchOffice()
    {
        return $this->belongsTo(BranchOffice::class, 'branch_office_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function customerContact()
    {
        return $this->belongsTo(CustomerContact::class, 'customer_contact_id');
    }

    public function products()
    {
        return $this->hasMany(QuotationProduct::class, 'quotation_id');
    }

    public function purchase()
    {
        return $this->hasOne(Purchase::class, 'quotation_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'quotation_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($quotation) {
            $branchOffice = $quotation->branchOffice;
            $lastQuotation = $branchOffice->quotations()
                ->whereNotNull('number')
                ->get()
                ->last();

            $start = 'CT' . $branchOffice->serial;
            $id = 1;
            if ($lastQuotation) {
                $number = explode("-", $lastQuotation->number)[1];
                $id = ($number * 1) + 1;
            }

            $quotation->number = createUniqueCode($start, $id);
            $quotation->save();
        });
    }
}
