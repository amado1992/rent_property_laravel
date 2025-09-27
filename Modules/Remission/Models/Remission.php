<?php

namespace Modules\Remission\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Quotation\Models\Quotation;

/**
 * @OA\Schema (
 *      schema="CreateRemission",
 *      required={"date", "address", "location", "receives", "quotation_id", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date-time"
 *      ),
 *      @OA\Property (
 *          property="address",
 *          description="address",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="location",
 *          description="location",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="receives",
 *          description="receives",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="quotation_id",
 *          description="quotation_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/CreateRemissionProduct")
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateRemission",
 *      required={"date", "address", "location", "receives", "quotation_id", "products"},
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date-time"
 *      ),
 *      @OA\Property (
 *          property="address",
 *          description="address",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="location",
 *          description="location",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="receives",
 *          description="receives",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="quotation_id",
 *          description="quotation_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/UpdateRemissionProduct")
 *      )
 * )
 */
class Remission extends Model
{
    use SoftDeletes;

    public $table = 'remissions';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'date',
        'address',
        'location',
        'receives',
        'observations',
        'quotation_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'number' => 'string',
        'date' => 'datetime',
        'address' => 'string',
        'location' => 'string',
        'receives' => 'string',
        'observations' => 'string',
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
                'date' => 'required',
                'address' => 'required',
                'location' => 'required',
                'receives' => 'required',
                'quotation_id' => 'present|nullable|exists:quotations,id',
                'products' => 'present|nullable',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        } else {
            return [
                'date' => 'required',
                'address' => 'required',
                'location' => 'required',
                'receives' => 'required',
                'quotation_id' => 'present|nullable|exists:quotations,id',
                'products' => 'present|nullable',
                'products.*.id' => 'present|nullable|exists:remission_products,id',
                'products.*.description' => 'required',
                'products.*.amount_piece' => 'required',
                'products.*.amount_kilograms' => 'required',
                'products.*.product_id' => 'required|exists:products,id'
            ];
        }
    }

    public function getDateAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function products()
    {
        return $this->hasMany(RemissionProduct::class, 'remission_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($remission) {
            $start = 'REM';
            $remission->number = createUniqueCode($start, $remission->id);
            $remission->save();
        });
    }
}
