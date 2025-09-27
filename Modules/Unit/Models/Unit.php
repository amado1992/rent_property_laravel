<?php

namespace Modules\Unit\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypeUnit;
use Modules\Property\Models\Property;

class Unit extends Model
{
    public $table = 'units';
    public $appends = [];

    protected $fillable = [
        'name',
        'description',
        'address',
        'types_units_id',
        'properties_id',
        'area'
    ];

    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'address' => 'string',
        'types_units_id' => 'integer',
        'properties_id' => 'integer',
        'area' => 'decimal:2'
    ];

    /**
     * Get the unit that owns the type unit.
     */
    public function typeUnit() {
        return $this->belongsTo(TypeUnit::class, 'types_units_id');
    }

    /**
     * Get the unit that owns the property.
     */
    public function property() {
        return $this->belongsTo(Property::class, 'properties_id');
    }
}
