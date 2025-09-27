<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\Municipality;

/**
 * Class MunicipalityDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *     schema="MunicipalityDto",
 *     required={},
 *     @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="state_code",
 *          description="state_code",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     )
 * )
 */
class MunicipalityDto
{
    use JsonSerializeTrait;

    public $id;
    public $code;
    public $state_code;
    public $name;

    public function __construct(Municipality $municipality)
    {
        $this->id = $municipality->id;
        $this->code = $municipality->code;
        $this->state_code = $municipality->state_code;
        $this->name = $municipality->name;
    }
}
