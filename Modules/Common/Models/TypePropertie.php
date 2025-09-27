<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class TypePropertie extends Model
{
    public $table = 'types_properties';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];
}
