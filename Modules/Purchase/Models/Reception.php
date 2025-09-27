<?php

namespace Modules\Purchase\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as Model;
use Modules\User\Models\User;

/**
 * @OA\Schema (
 *      schema="CreateReception",
 *      required={"date", "document_number", "delivery_method", "discount_applied", "subtotal", "vat_applied",
 *                "total", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="document_number",
 *          description="document_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="delivery_method",
 *          description="delivery_method",
 *          type="string"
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
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/CreateReceptionProduct")
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateReception",
 *      required={"date", "document_number", "delivery_method", "discount_applied", "subtotal", "vat_applied",
 *                "total", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="document_number",
 *          description="document_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="delivery_method",
 *          description="delivery_method",
 *          type="string"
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
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/UpdateReceptionProduct")
 *      )
 * )
 */
class Reception extends Model
{
    public $table = 'receptions';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'date',
        'document_number',
        'delivery_method',
        'status',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'total',
        'observations',
        'purchase_id',
        'user_authorize_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'date' => 'date',
        'document_number' => 'string',
        'delivery_method' => 'string',
        'status' => 'string',
        'discount_applied' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat_applied' => 'decimal:2',
        'total' => 'decimal:2',
        'observations' => 'string',
        'purchase_id' => 'integer',
        'user_authorize_id' => 'integer'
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
                'document_number' => 'required',
                'delivery_method' => 'required|in:SUCURSAL,ENTREGA_EXPRESS',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'products' => 'required',
                'products.*.amount_piece_received' => 'required',
                'products.*.amount_kilograms_received' => 'required',
                'products.*.discount_applied_received' => 'required',
                'products.*.subtotal_received' => 'required',
                'products.*.vat_applied_received' => 'required',
                'products.*.total_received' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        } else {
            return [
                'date' => 'required',
                'document_number' => 'required',
                'delivery_method' => 'required|in:SUCURSAL,ENTREGA_EXPRESS',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'products' => 'required',
                'products.*.id' => 'present|nullable|exists:purchase_products,id',
                'products.*.amount_piece_received' => 'required',
                'products.*.amount_kilograms_received' => 'required',
                'products.*.discount_applied_received' => 'required',
                'products.*.subtotal_received' => 'required',
                'products.*.vat_applied_received' => 'required',
                'products.*.total_received' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        }
    }

    public function getDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    public function userAuthorize()
    {
        return $this->belongsTo(User::class, 'user_authorize_id');
    }

    public function products()
    {
        return $this->hasMany(PurchaseProduct::class, 'reception_id');
    }
}
