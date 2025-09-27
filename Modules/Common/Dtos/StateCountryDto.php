<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\StateCountry;

/**
 * Class StateCountryDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *     schema="StateCountryDto",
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
 *          property="name",
 *          description="name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="country_id",
 *          description="country_id",
 *          type="integer",
 *          format="int32"
 *     )
 * )
 */
class StateCountryDto
{
    use JsonSerializeTrait;

    public $id;
    public $code;
    public $name;
    public $country_id;

    public function __construct(StateCountry $stateCountry)
    {
        $this->id = $stateCountry->id;
        $this->code = $stateCountry->code;
        $this->name = $stateCountry->name;
        $this->country_id = $stateCountry->country_id;
    }
}
