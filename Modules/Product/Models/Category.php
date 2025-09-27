<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    public $table = 'categorys';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'key',
        'name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'key' => 'string',
        'name' => 'string'
    ];
}
