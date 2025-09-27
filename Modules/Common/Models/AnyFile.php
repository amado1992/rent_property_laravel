<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnyFile extends Model
{
    public $table = 'any_files';

    protected $fillable = [
        'url',
        'name',
        'mime_type',
        'folder_name',
        'contracts_id',
        'products_id',
        'properties_id',
        'payments_id',
        'post_image'
    ];

    protected $casts = [
        'url' => 'string',
        'name' => 'string',
        'mime_type' => 'string',
        'folder_name' => 'string',
        'contracts_id' => 'integer',
        'products_id' => 'integer',
        'properties_id' => 'integer',
        'payments_id' => 'integer',
        'post_image' => 'boolean'
    ];
}
