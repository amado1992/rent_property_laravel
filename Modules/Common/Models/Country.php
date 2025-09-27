<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Schema (
 *      schema="Country",
 *      required={"name", "phone_code", "iso_code"},
 *      Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      Property (
 *          property="phone_code",
 *          description="phone_code",
 *          type="integer",
 *          format="int32"
 *      ),
 *      Property (
 *          property="iso_code",
 *          description="iso_code",
 *          type="string"
 *      )
 * )
 */
class Country extends Model
{
    use SoftDeletes;

    public $table = 'countries';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'name',
        'phone_code',
        'iso_code'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'phone_code' => 'integer',
        'iso_code' => 'string'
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
                'name' => 'required|unique:countries,name,NULL,id,deleted_at,NULL',
                'phone_code' => 'required|unique:countries,phone_code,NULL,id,deleted_at,NULL',
                'iso_code' => 'required|unique:countries,iso_code,NULL,id,deleted_at,NULL'
            ];
        } else {
            return [
                'name' => 'required||unique:countries,name,' . $id . ',id,deleted_at,NULL',
                'phone_code' => 'required|unique:countries,phone_code,' . $id . ',id,deleted_at,NULL',
                'iso_code' => 'required|unique:countries,iso_code,' . $id . ',id,deleted_at,NULL'
            ];
        }
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($country) {
            $country->name = time() . '::' . $country->name;
            $country->phone_code = time() . '::' . $country->phone_code;
            $country->iso_code = time() . '::' . $country->iso_code;
            $country->save();
        });
    }
}
