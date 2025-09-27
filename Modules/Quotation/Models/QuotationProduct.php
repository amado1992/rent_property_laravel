<?php

namespace Modules\Quotation\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Models\Product;

/**
 * @OA\Schema (
 *      schema="CreateQuotationProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "percent", "price", "discount", "discount_applied",
 *                "subtotal", "vat", "vat_applied", "total", "product_id"},
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="text_long",
 *          description="text_long",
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
 *          property="percent",
 *          description="percent",
 *          type="integer",
 *          format="int32"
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
 *          format="number"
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
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateQuotationProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "percent", "price", "discount", "discount_applied",
 *                "subtotal", "vat", "vat_applied", "total", "product_id"},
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
 *          property="text_long",
 *          description="text_long",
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
 *          property="percent",
 *          description="percent",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="price",
 *          description="price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="discount",
 *          description="discount",
 *          type="number",
 *          format="decimal"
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
 *          property="vat",
 *          description="vat",
 *          type="integer",
 *          format="int32"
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
 *          property="observations",
 *          description="observations",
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
class QuotationProduct extends Model
{
    use SoftDeletes;

    public $table = 'quotation_products';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'description',
        'text_long',
        'amount_piece',
        'amount_kilograms',
        'percent',
        'price',
        'discount',
        'discount_applied',
        'subtotal',
        'vat',
        'vat_applied',
        'total',
        'observations',
        'product_id',
        'quotation_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'description' => 'string',
        'text_long' => 'string',
        'amount_piece' => 'decimal:2',
        'amount_kilograms' => 'decimal:2',
        'percent' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'integer',
        'discount_applied' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat' => 'integer',
        'vat_applied' => 'decimal:2',
        'total' => 'decimal:2',
        'observations' => 'string',
        'product_id' => 'integer',
        'quotation_id' => 'integer'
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
                'percent' => 'required',
                'price' => 'required',
                'discount' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'product_id' => 'required|exists:products,id'
            ];
        } else {
            return [
                'description' => 'required',
                'amount_piece' => 'required',
                'amount_kilograms' => 'required',
                'percent' => 'required',
                'price' => 'required',
                'discount' => 'required',
                'discount_applied' => 'required',
                'subtotal' => 'required',
                'vat' => 'required',
                'vat_applied' => 'required',
                'total' => 'required',
                'product_id' => 'required|exists:products,id'
            ];
        }
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
