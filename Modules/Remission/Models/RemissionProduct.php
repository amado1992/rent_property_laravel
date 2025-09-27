<?php

namespace Modules\Remission\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Models\Product;

/**
 * @OA\Schema (
 *      schema="CreateRemissionProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "product_id"},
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
 *      schema="UpdateRemissionProduct",
 *      required={"description", "amount_piece", "amount_kilograms", "product_id"},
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
class RemissionProduct extends Model
{
    use SoftDeletes;

    public $table = 'remission_products';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'description',
        'amount_piece',
        'amount_kilograms',
        'observations',
        'product_id',
        'remission_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'description' => 'string',
        'amount_piece' => 'decimal:2',
        'amount_kilograms' => 'decimal:2',
        'observations' => 'string',
        'product_id' => 'integer',
        'remission_id' => 'integer'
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
                'product_id' => 'required|exists:products,id'
            ];
        } else {
            return [
                'description' => 'required',
                'amount_piece' => 'required',
                'amount_kilograms' => 'required',
                'product_id' => 'required|exists:products,id'
            ];
        }
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
