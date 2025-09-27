<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Schema (
 *      schema="StoreFile",
 *      required={"url", "name", "model_id", "model_type"},
 *      Property (
 *          property="url",
 *          description="url",
 *          type="string"
 *      ),
 *      Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      Property (
 *          property="model_id",
 *          description="model_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      Property (
 *          property="model_type",
 *          description="model_type",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="StoreFileDto",
 *      required={},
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
 *          property="url_complete",
 *          description="url_complete",
 *          type="string"
 *      )
 * )
 */
class StoreFile extends Model
{
    use SoftDeletes;

    public $table = 'store_files';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'url',
        'name',
        'model_id',
        'model_type'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'url' => 'string',
        'name' => 'string',
        'model_id' => 'integer',
        'model_type' => 'string'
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
                'url' => 'required|unique:store_files,url,NULL,id,deleted_at,NULL',
                'name' => 'required',
                'model_id' => 'required',
                'model_type' => 'required'
            ];
        } else {
            return [
                'url' => 'required|required|unique:store_files,url,' . $id . ',id,deleted_at,NULL',
                'name' => 'required',
                'model_id' => 'required',
                'model_type' => 'required'
            ];
        }
    }

    public function getUrlCompleteAttribute()
    {
        return Storage::disk('public')->url($this->attributes['url']);
    }

    public function model()
    {
        return $this->morphTo();
    }

    public static function boot()
    {
        parent::boot();

        self::deleting(function ($storeFile) {
            Storage::disk('public')->delete($storeFile->url);
        });

        static::deleted(function ($storeFile) {
            $storeFile->url = time() . '::' . $storeFile->url;
            $storeFile->save();
        });
    }
}
