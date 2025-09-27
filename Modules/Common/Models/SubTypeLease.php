<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
class SubTypeLease extends Model
{
    public $table = 'subtypes_leases';
    public $appends = [];
    protected $fillable = [];
    protected $casts = [];

    /**
     * Get the type lease that owns the subtype lease.
     */
    public function typeLease() {
        return $this->belongsTo(TypeLease::class, 'type_lease_id');
    }
}
