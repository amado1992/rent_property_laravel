<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="UnitMeasurement",
 *      required={"key_sat", "description"},
 *      Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class UnitMeasurement extends Model
{
    use SoftDeletes;

    public $table = 'unit_measurements';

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
        'id' => 'integer',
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
                'key_sat' => 'required|unique:unit_measurements,key_sat,NULL,id,deleted_at,NULL',
                'description' => 'required|unique:unit_measurements,description,NULL,id,deleted_at,NULL'
            ];
        } else {
            return [
                'key_sat' => 'required|unique:unit_measurements,key_sat,' . $id . ',id,deleted_at,NULL',
                'description' => 'required|unique:unit_measurements,description,' . $id . ',id,deleted_at,NULL'
            ];
        }
    }
}
