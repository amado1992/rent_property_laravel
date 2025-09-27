<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model as Model;

/**
 * @OA\Schema (
 *      schema="CreateMotiveMovement",
 *      required={"name", "operation", "description"},
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="operation",
 *          description="operation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateMotiveMovement",
 *      required={"name", "operation", "description"},
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="operation",
 *          description="operation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class MotiveMovement extends Model
{
    public $table = 'motive_movements';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'name',
        'operation',
        'system',
        'description'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'name' => 'string',
        'operation' => 'string',
        'system' => 'boolean',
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
                'name' => 'required',
                'operation' => 'required',
                'description' => 'required'
            ];
        } else {
            return [
                'name' => 'required',
                'operation' => 'required',
                'description' => 'required'
            ];
        }
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($motive_movement) {
            $start = 'MM';
            $motive_movement->number = createUniqueCode($start, $motive_movement->id);
            $motive_movement->save();
        });
    }
}
