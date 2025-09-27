<?php

namespace Modules\Property\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProprietaryProperty extends Model
{

    public $table = 'proprietary_property';
    public $appends = [];

    protected $fillable = [
        'proprietors_id',
        'properties_id'
    ];

    protected $casts = [
        'proprietors_id' => 'integer',
        'properties_id' => 'integer'
    ];
}
