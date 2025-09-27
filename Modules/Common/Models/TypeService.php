<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
class TypeService extends Model
{
    public $table = 'types_services';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];
}
