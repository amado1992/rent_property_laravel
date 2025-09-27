<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TypeLease extends Model
{
    public $table = 'types_leases';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];

    /**
     * Get the subtypes lease for the type lease.
     */
    public function subTypesLease() {
        return $this->hasMany(SubTypeLease::class, 'type_lease_id');
    }
}
