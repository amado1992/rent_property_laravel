<?php

namespace Modules\Contract\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    public $table = 'companies';

    protected $fillable = [
        'key',
        'name'
    ];

    protected $casts = [
        'key' => 'string',
        'name' => 'string'
    ];
}
