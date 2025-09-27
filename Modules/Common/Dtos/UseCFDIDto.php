<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\UseCFDI;

/**
 * Class UseCFDIDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="UseCFDIDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class UseCFDIDto
{
    use JsonSerializeTrait;

    public $id;
    public $key;
    public $description;

    public function __construct(UseCFDI $useCFDI)
    {
        $this->id = $useCFDI->id;
        $this->key_sat = $useCFDI->key_sat;
        $this->description = $useCFDI->description;
    }
}
