<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\BranchOffice;

/**
 * Class BranchOfficeDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="BranchOfficeDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="serial",
 *          description="serial",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="whatsapp",
 *          description="whatsapp",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="street",
 *          description="street",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="exterior_number",
 *          description="exterior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="interior_number",
 *          description="interior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cologne",
 *          description="cologne",
 *          ref="#/components/schemas/CologneDto"
 *      ),
 *      @OA\Property (
 *          property="location",
 *          description="location",
 *          ref="#/components/schemas/LocationDto"
 *      ),
 *      @OA\Property (
 *          property="municipality",
 *          description="municipality",
 *          ref="#/components/schemas/MunicipalityDto"
 *      ),
 *      @OA\Property (
 *          property="state_country",
 *          description="state_country",
 *          ref="#/components/schemas/StateCountryDto"
 *      ),
 *      @OA\Property (
 *          property="country",
 *          description="country",
 *          ref="#/components/schemas/CountryDto"
 *      ),
 *      @OA\Property (
 *          property="postal_code",
 *          description="postal_code",
 *          ref="#/components/schemas/PostalCodeDto"
 *      )
 * )
 */
class BranchOfficeDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $name;
    public $serial;
    public $email;
    public $phone;
    public $whatsapp;
    public $street;
    public $exterior_number;
    public $interior_number;
    public $cologne;
    public $location;
    public $municipality;
    public $state_country;
    public $country;
    public $postal_code;

    public function __construct(BranchOffice $branchOffice)
    {
        $this->id = $branchOffice->id;
        $this->number = $branchOffice->number;
        $this->name = $branchOffice->name;
        $this->serial = $branchOffice->serial;
        $this->email = $branchOffice->email;
        $this->phone = $branchOffice->phone;
        $this->whatsapp = $branchOffice->whatsapp;
        $this->street = $branchOffice->street;
        $this->exterior_number = $branchOffice->exterior_number;
        $this->interior_number = $branchOffice->interior_number;
        $this->cologne = new CologneDto($branchOffice->cologne);
        $this->location = $branchOffice->location ? new LocationDto($branchOffice->location) : null;
        $this->municipality = new MunicipalityDto($branchOffice->municipality);
        $this->state_country = new StateCountryDto($branchOffice->stateCountry);
        $this->country = new CountryDto($branchOffice->country);
        $this->postal_code = new PostalCodeDto($branchOffice->postalCode);
    }
}
