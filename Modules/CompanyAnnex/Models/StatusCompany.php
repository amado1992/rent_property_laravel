<?php

namespace Modules\CompanyAnnex\Models;

use Illuminate\Database\Eloquent\Model;
class StatusCompany extends Model
{
    public $table = 'status_company';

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
