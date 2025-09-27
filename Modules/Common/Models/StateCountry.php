<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="StateCountry",
 *      required={"name"},
 *      Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *      ),
 *      Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      )
 * )
 */
class StateCountry extends Model
{
    use SoftDeletes;

    public $table = 'states_countries';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'code',
        'name',
        'country_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'code' => 'string',
        'name' => 'string',
        'country_id' => 'integer'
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
                'name' => 'required',
                'country_id' => 'required|exists:countries:id'
            ];
        } else {
            return [
                'code' => 'required',
                'name' => 'required',
                'country_id' => 'required|exists:countries:id'
            ];
        }
    }
}
