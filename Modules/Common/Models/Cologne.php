<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="Cologne",
 *      required={"code", "postal_code", "name"},
 *      Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *      ),
 *      Property (
 *          property="postal_code",
 *          description="postal_code",
 *          type="string"
 *      ),
 *      Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      )
 * )
 */
class Cologne extends Model
{
    use SoftDeletes;

    public $table = 'colognes';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'code',
        'postal_code',
        'name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'code' => 'string',
        'postal_code' => 'string',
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
                'postal_code' => 'required',
                'name' => 'required'
            ];
        } else {
            return [
                'code' => 'required',
                'postal_code' => 'required',
                'name' => 'required'
            ];
        }
    }
}
