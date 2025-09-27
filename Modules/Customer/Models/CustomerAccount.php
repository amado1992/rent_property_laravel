<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Bank\Models\Bank;

/**
 * @OA\Schema (
 *      schema="CreateCustomerAccount",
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
 *      schema="UpdateCustomerAccount",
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
class CustomerAccount extends Model
{
    use SoftDeletes;

    public $table = 'customer_accounts';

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
        'active',
        'customer_id'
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
        'active' => 'boolean',
        'customer_id' => 'integer'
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

    public function originAccounts()
    {
        return $this->hasMany(Bank::class, 'origin_customer_id');
    }

    public function getIsAccountCanBeDeletedAttribute()
    {
        return !$this->originAccounts()->count() > 0;
    }
}
