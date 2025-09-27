<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="Municipality",
 *      required={"code", "state_code", "name"},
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
 *          property="name",
 *          description="name",
 *          type="string"
 *      )
 * )
 */
class Municipality extends Model
{
    use SoftDeletes;

    public $table = 'municipalities';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'code',
        'state_code',
        'name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'code' => 'string',
        'state_code' => 'string',
        'name' => 'string'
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
                'name' => 'required'
            ];
        } else {
            return [
                'code' => 'required',
                'state_code' => 'required',
                'name' => 'required'
            ];
        }
    }
}
