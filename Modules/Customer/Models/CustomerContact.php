<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema (
 *      schema="CreateCustomerContact",
 *      required={"name", "email", "phone"},
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateCustomerContact",
 *      required={"name", "email", "phone"},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      )
 * )
 */
class CustomerContact extends Model
{
    use SoftDeletes;

    public $table = 'customer_contacts';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'name',
        'email',
        'phone',
        'customer_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'name' => 'string',
        'email' => 'string',
        'phone' => 'string',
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
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required'
            ];
        } else {
            return [
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required'
            ];
        }
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
