<?php

namespace Modules\Configuration\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema (
 *      schema="CreateAccountConfiguration",
 *      required={"bank_name", "bank_rfc", "number_account"},
 *      @OA\Property (
 *          property="bank_name",
 *          description="bank_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="bank_rfc",
 *          description="bank_rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number_account",
 *          description="number_account",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateAccountConfiguration",
 *      required={"bank_name", "bank_rfc", "number_account"},
 *      @OA\Property (
 *          property="bank_name",
 *          description="bank_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="bank_rfc",
 *          description="bank_rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number_account",
 *          description="number_account",
 *          type="string"
 *      )
 * )
 */
class AccountConfiguration extends Model
{
    use SoftDeletes;

    public $table = 'account_configurations';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'bank_name',
        'bank_rfc',
        'number_account',
        'active'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'bank_name' => 'string',
        'bank_rfc' => 'string',
        'number_account' => 'string',
        'active' => 'boolean'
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
                'bank_name' => 'required',
                'bank_rfc' => 'required',
                'number_account' => 'required'
            ];
        } else {
            return [
                'bank_name' => 'required',
                'bank_rfc' => 'required',
                'number_account' => 'required'
            ];
        }
    }
    public function getIsAccountCanBeDeletedAttribute()
    {
        return false;
    }
}
