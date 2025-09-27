<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="PostalCode",
 *      required={"code", "state_code", "municipality_code"},
 *      Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *      ),
 *      Property (
 *          property="state_code",
 *          description="state_code",
 *          type="string"
 *      ),
 *      Property (
 *          property="municipality_code",
 *          description="municipality_code",
 *          type="string"
 *      ),
 *      Property (
 *          property="location_code",
 *          description="location_code",
 *          type="string"
 *      )
 * )
 */
class PostalCode extends Model
{
    use SoftDeletes;

    public $table = 'postal_codes';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'code',
        'state_code',
        'municipality_code',
        'location_code'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'code' => 'string',
        'state_code' => 'string',
        'municipality_code' => 'string',
        'location_code' => 'string'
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
                'code' => 'required',
                'state_code' => 'required',
                'municipality_code' => 'required'
            ];
        } else {
            return [
                'code' => 'required',
                'state_code' => 'required',
                'municipality_code' => 'required'
            ];
        }
    }
}
