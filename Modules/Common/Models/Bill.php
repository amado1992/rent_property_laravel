<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema (
 *      schema="CreateBill",
 *      required={"name_bank", "number", "clabe"},
 *      @OA\Property (
 *          property="name_bank",
 *          description="name_bank",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="clabe",
 *          description="clabe",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateBill",
 *      required={"name_bank", "number", "clabe"},
 *      @OA\Property (
 *          property="name_bank",
 *          description="name_bank",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="clabe",
 *          description="clabe",
 *          type="string"
 *      )
 * )
 */
class Bill extends Model
{
    use SoftDeletes;

    public $table = 'bills';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'name_bank',
        'number',
        'clabe'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'name_bank' => 'string',
        'number' => 'string',
        'clabe' => 'string'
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
                'name_bank' => 'required',
                'number' => 'required',
                'clabe' => 'required'
            ];
        } else {
            return [
                'name_bank' => 'required',
                'number' => 'required',
                'clabe' => 'required'
            ];
        }
    }
}
