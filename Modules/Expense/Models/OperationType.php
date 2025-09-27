<?php

namespace Modules\Expense\Models;

use Illuminate\Database\Eloquent\Model;

class OperationType extends Model
{
    public $table = 'operation_type';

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
