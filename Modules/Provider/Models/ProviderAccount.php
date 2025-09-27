<?php

namespace Modules\Provider\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Bank\Models\Bank;

/**
 * @OA\Schema (
 *      schema="CreateProviderAccount",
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
 *      schema="UpdateProviderAccount",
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
class ProviderAccount extends Model
{
    use SoftDeletes;

    public $table = 'provider_accounts';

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
        'provider_id'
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
        'provider_id' => 'integer'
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

    public function destinyAccounts()
    {
        return $this->hasMany(Bank::class, 'destiny_provider_id');
    }

    public function getIsAccountCanBeDeletedAttribute()
    {
        return !$this->destinyAccounts()->count() > 0;
    }
}
