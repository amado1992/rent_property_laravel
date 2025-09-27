<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;
class Mode extends Model
{
    public $table = 'mode';

    protected $fillable = [
        'key',
        'name',
        'description'
    ];

    protected $casts = [
        'key' => 'string',
        'name' => 'string',
        'description' => 'string'
    ];
}
