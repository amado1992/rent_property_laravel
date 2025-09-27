<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema (
 *      schema="PaymentMethod",
 *      required={"key_sat", "description"},
 *      @OA\Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class PaymentMethod extends Model
{
    use SoftDeletes;

    public $table = 'payment_methods';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'key_sat',
        'description'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'key_sat' => 'string',
        'description' => 'string'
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
                'key_sat' => 'required|unique:payment_methods,key_sat,NULL,id,deleted_at,NULL',
                'description' => 'required|unique:payment_methods,description,NULL,id,deleted_at,NULL'
            ];
        } else {
            return [
                'key_sat' => 'required|unique:payment_methods,key_sat,' . $id . ',id,deleted_at,NULL',
                'description' => 'required|unique:payment_methods,description,' . $id . ',id,deleted_at,NULL'
            ];
        }
    }
}
