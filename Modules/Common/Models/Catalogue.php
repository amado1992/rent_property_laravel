<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\ConsignmentNote\Models\ConsignmentNoteProductAmount;
use Modules\ConsignmentNote\Models\ConsignmentNoteProductMerchandise;
use Modules\Invoice\Models\InvoiceProduct;
use Modules\Liquidation\Models\LiquidationProductCharge;
use Modules\Liquidation\Models\LiquidationProductPayment;
use Modules\Product\Models\Product;

/**
 * @OA\Schema (
 *      schema="CreateCatalogue",
 *      required={"key_sat", "description", "is_dangerous_material"},
 *      @OA\Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="is_dangerous_material",
 *          description="is_dangerous_material",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateCatalogue",
 *      required={"key_sat", "description", "is_dangerous_material"},
 *      @OA\Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="is_dangerous_material",
 *          description="is_dangerous_material",
 *          type="string"
 *      )
 * )
 */
class Catalogue extends Model
{
    use SoftDeletes;

    public $table = 'catalogues';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'key_sat',
        'description',
        'is_dangerous_material'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'key_sat' => 'string',
        'description' => 'string',
        'is_dangerous_material' => 'string'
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
                'key_sat' => 'required|unique:catalogues,key_sat,NULL,id,deleted_at,NULL',
                'description' => 'required|unique:catalogues,description,NULL,id,deleted_at,NULL',
                'is_dangerous_material' => 'required'
            ];
        } else {
            return [
                'key_sat' => 'required|unique:catalogues,key_sat,' . $id . ',id,deleted_at,NULL',
                'description' => 'required|unique:catalogues,description,' . $id . ',id,deleted_at,NULL',
                'is_dangerous_material' => 'required'
            ];
        }
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'catalogue_id');
    }

    public function invoiceProducts()
    {
        return $this->hasMany(InvoiceProduct::class, 'catalogue_id');
    }

    public function consignmentNoteProductAmounts()
    {
        return $this->hasMany(ConsignmentNoteProductAmount::class, 'catalogue_id');
    }

    public function consignmentNoteProductMerchandises()
    {
        return $this->hasMany(ConsignmentNoteProductMerchandise::class, 'catalogue_id');
    }

    public function liquidationProductPayments()
    {
        return $this->hasMany(LiquidationProductPayment::class, 'catalogue_id');
    }

    public function liquidationProductCharges()
    {
        return $this->hasMany(LiquidationProductCharge::class, 'catalogue_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($catalogue) {
            $catalogue->key_sat = time() . '::' . $catalogue->key_sat;
            $catalogue->description = time() . '::' . $catalogue->description;
            $catalogue->save();
        });
    }
}
