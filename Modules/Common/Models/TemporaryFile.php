<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Class TemporaryFile
 * @package Modules\Common\Models
 *
 * @OA\Schema (
 *     schema = "CreateTemporaryFile",
 *     required={"file", "model"},
 *     @OA\Property (
 *          property="file",
 *          description="File to upload.",
 *          type="file",
 *          format="binary"
 *     ),
 *     @OA\Property (
 *          property="model",
 *          description="Model to which the file belongs. Possible values: ['User']",
 *          type="string"
 *     )
 * )
 */
class TemporaryFile extends Model
{
    public $table = 'temporary_files';

    public $appends = ['url_complete', 'mime_type', 'folder_name'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'url',
        'name',
        'model'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'url' => 'string',
        'name' => 'string',
        'model' => 'string'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'file' => 'required|file',
                'model' => 'required'
            ];
        } else {
            return [
                'file' => 'required|file',
                'model' => 'required'
            ];
        }
    }

    public function getUrlCompleteAttribute()
    {
        return Storage::disk('public')->url($this->attributes['url']);
    }

    public function getMimeTypeAttribute()
    {
        // Obtiene la ruta relativa (sin el dominio/base URL)
        $filePath = $this->attributes['url']; // Ej: "temporaryFiles/documento.pdf"

        // Verifica si el archivo existe
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->mimeType($filePath);
        }

        return null; // O un valor por defecto como 'application/octet-stream'
    }

    public function getFolderNameAttribute()
    {
        // Obtiene la ruta relativa (sin el dominio/base URL)
        $filePath = $this->attributes['url']; // Ej: "temporaryFiles/documento.pdf"

        // Verifica si el archivo existe
        if (Storage::disk('public')->exists($filePath)) {
            return basename(pathinfo($filePath, PATHINFO_DIRNAME));
        }

        return "";
    }

    public static function boot()
    {
        parent::boot();

        self::deleting(function ($temporaryFile) {
            Storage::disk('public')->delete($temporaryFile->url);
        });
    }
}
