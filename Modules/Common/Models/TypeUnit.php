<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Unit\Models\Unit;

class TypeUnit extends Model
{
    public $table = 'types_units';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];

    /**
     * Get the units for the type unit.
     */
    public function units()
    {
        return $this->hasMany(Unit::class, 'types_units_id');
    }
}
