<?php


namespace Modules\Common\Dtos;

use Modules\Common\Models\TemporaryFile;

/**
 * Class TemporaryFileDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="TemporaryFileDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="url",
 *          description="url",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="url_complete",
 *          description="url complete",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="model",
 *          description="model",
 *          type="string"
 *      )
 * )
 */
class TemporaryFileDto
{
    use JsonSerializeTrait;

    public $id;
    public $url;
    public $url_complete;
    public $name;
    public $model;
    public $mime_type;
    public $folder_name;

    public function __construct(TemporaryFile $temporaryFile)
    {
        $this->id = $temporaryFile->id;
        $this->url = $temporaryFile->url;
        $this->url_complete = $temporaryFile->url_complete;
        $this->name = $temporaryFile->name;
        $this->model = $temporaryFile->model;
        $this->mime_type = $temporaryFile->mime_type;
        $this->folder_name = $temporaryFile->folder_name;
    }
}
