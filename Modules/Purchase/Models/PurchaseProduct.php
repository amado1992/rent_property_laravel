<?php

namespace Modules\Purchase\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Modules\Product\Models\Product;
use Modules\Provider\Models\Provider;

/**
 * @OA\Schema (
 *      schema="CreatePurchaseProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "price", "discount", "discount_applied", "subtotal",
 *                "vat", "vat_applied", "total", "product_id", "provider_id"},
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount_piece",
 *          description="amount_piece",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms",
 *          description="amount_kilograms",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="price",
 *          description="price",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="discount",
 *          description="discount",
 *          type="number",
 *          format="number"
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
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="vat",
 *          description="vat",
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
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product_id",
 *          description="product_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="provider_id",
 *          description="provider_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdatePurchaseProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "price", "discount", "discount_applied", "subtotal",
 *                "vat", "vat_applied", "total", "product_id", "provider_id"},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount_piece",
 *          description="amount_piece",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms",
 *          description="amount_kilograms",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="price",
 *          description="price",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="discount",
 *          description="discount",
 *          type="number",
 *          format="number"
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
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="vat",
 *          description="vat",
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
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product_id",
 *          description="product_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="provider_id",
 *          description="provider_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="CreateReceptionProduct",
 *      required={"amount_piece_received", "amount_kilograms_received", "discount_applied_received", "subtotal_received",
 *                "vat_applied_received", "total_received", "product_id"},
 *      @OA\Property (
 *          property="amount_piece_received",
 *          description="amount_piece_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms_received",
 *          description="amount_kilograms_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="discount_applied_received",
 *          description="discount_applied_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal_received",
 *          description="subtotal_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied_received",
 *          description="vat_applied_received",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="total_received",
 *          description="total_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="observations_received",
 *          description="observations_received",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product_id",
 *          description="product_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateReceptionProduct",
 *      required={"amount_piece_received", "amount_kilograms_received", "discount_applied_received", "subtotal_received",
 *                "vat_applied_received", "total_received", "product_id"},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="amount_piece_received",
 *          description="amount_piece_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms_received",
 *          description="amount_kilograms_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="discount_applied_received",
 *          description="discount_applied_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal_received",
 *          description="subtotal_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied_received",
 *          description="vat_applied_received",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="total_received",
 *          description="total_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="observations_received",
 *          description="observations_received",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product_id",
 *          description="product_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class PurchaseProduct extends Model
{
    public $table = 'purchase_products';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'description',
        'amount_piece',
        'amount_kilograms',
        'price',
        'discount',
        'discount_applied',
        'subtotal',
        'vat',
        'vat_applied',
        'total',
        'observations',
        'amount_piece_received',
        'amount_kilograms_received',
        'discount_applied_received',
        'subtotal_received',
        'vat_applied_received',
        'total_received',
        'observations_received',
        'product_id',
        'provider_id',
        'purchase_id',
        'reception_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'description' => 'string',
        'amount_piece' => 'decimal:2',
        'amount_kilograms' => 'decimal:2',
        'price' => 'decimal:2',
        'discount' => 'integer',
        'discount_applied' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat' => 'decimal:2',
        'vat_applied' => 'decimal:2',
        'total' => 'decimal:2',
        'observations' => 'string',
        'amount_piece_received' => 'decimal:2',
        'amount_kilograms_received' => 'decimal:2',
        'discount_applied_received' => 'decimal:2',
        'subtotal_received' => 'decimal:2',
        'vat_applied_received' => 'decimal:2',
        'total_received' => 'decimal:2',
        'observations_received' => 'string',
        'product_id' => 'integer',
        'provider_id' => 'integer',
        'purchase_id' => 'integer',
        'reception_id' => 'integer'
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
                'description' => 'required',
                'amount_piece' => 'required',
                'amount_kilograms' => 'required',
                'price' => 'required',
                'discount' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'product_id' => 'required|exists:products,id',
                'provider_id' => 'required|exists:providers,id'
            ];
        } else {
            return [
                'description' => 'required',
                'amount_piece' => 'required',
                'amount_kilograms' => 'required',
                'price' => 'required',
                'discount' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'product_id' => 'required|exists:products,id',
                'provider_id' => 'required|exists:providers,id'
            ];
        }
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }
}
