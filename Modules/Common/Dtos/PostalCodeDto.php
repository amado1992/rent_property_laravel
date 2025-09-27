<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\PostalCode;

/**
 * Class PostalCodeDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="PostalCodeDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="state_code",
 *          description="state_code",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="municipality_code",
 *          description="municipality_code",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="location_code",
 *          description="location_code",
 *          type="string"
 *      )
 * )
 */
class PostalCodeDto
{
    use JsonSerializeTrait;

    public $id;
    public $code;
    public $state_code;
    public $municipality_code;
    public $location_code;

    public function __construct(PostalCode $postalCode)
    {
        $this->id = $postalCode->id;
        $this->code = $postalCode->code;
        $this->state_code = $postalCode->state_code;
        $this->municipality_code = $postalCode->municipality_code;
        $this->location_code = $postalCode->location_code;
    }
}
