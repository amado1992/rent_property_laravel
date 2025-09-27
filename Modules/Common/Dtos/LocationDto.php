<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\Location;

/**
 * Class LocationDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *     schema="LocationDto",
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
class LocationDto
{
    use JsonSerializeTrait;

    public $id;
    public $code;
    public $state_code;
    public $name;

    public function __construct(Location $location)
    {
        $this->id = $location->id;
        $this->code = $location->code;
        $this->state_code = $location->state_code;
        $this->name = $location->name;
    }
}
