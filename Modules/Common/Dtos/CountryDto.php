<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\Country;

/**
 * Class CountryDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *     schema="CountryDto",
 *     required={},
 *     @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="phone_code",
 *          description="phone_code",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="iso_code",
 *          description="iso_code",
 *          type="string"
 *     )
 * )
 */
class CountryDto
{
    use JsonSerializeTrait;

    public $id;
    public $name;
    public $phone_code;
    public $iso_code;

    public function __construct(Country $country)
    {
        $this->id = $country->id;
        $this->name = $country->name;
        $this->phone_code = $country->phone_code;
        $this->iso_code = $country->iso_code;
    }
}
