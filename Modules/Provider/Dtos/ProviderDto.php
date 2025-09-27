<?php

namespace Modules\Provider\Dtos;

use Modules\Common\Dtos\CologneDto;
use Modules\Common\Dtos\CountryDto;
use Modules\Common\Dtos\FiscalRegimenDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\LocationDto;
use Modules\Common\Dtos\MunicipalityDto;
use Modules\Common\Dtos\PaymentFormatDto;
use Modules\Common\Dtos\PaymentMethodDto;
use Modules\Common\Dtos\PostalCodeDto;
use Modules\Common\Dtos\StateCountryDto;
use Modules\Common\Dtos\UseCFDIDto;
use Modules\Provider\Models\Provider;

/**
 * Class ProviderDto
 * @package Modules\Provider\Dtos
 *
 * @OA\Schema (
 *     schema="ProviderDto",
 *     required={},
 *     @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="reason_social",
 *          description="reason_social",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="rfc",
 *          description="rfc",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="cellphone",
 *          description="cellphone",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="street",
 *          description="street",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="interior_number",
 *          description="interior_number",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="exterior_number",
 *          description="exterior_number",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="payment_term",
 *          description="payment_term",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="contact_name",
 *          description="contact_name",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="contact_email",
 *          description="contact_email",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="contact_phone",
 *          description="contact_phone",
 *          type="string"
 *     ),
 *     @OA\Property (
 *          property="fiscal_regimen",
 *          description="fiscal_regimen",
 *          ref="#/components/schemas/FiscalRegimenDto"
 *     ),
 *     @OA\Property (
 *          property="use_cfdi",
 *          description="use_cfdi",
 *          ref="#/components/schemas/UseCFDIDto"
 *     ),
 *     @OA\Property (
 *          property="payment_method",
 *          description="payment_method",
 *          ref="#/components/schemas/PaymentMethodDto"
 *     ),
 *     @OA\Property (
 *          property="payment_format",
 *          description="payment_format",
 *          ref="#/components/schemas/PaymentFormatDto"
 *     ),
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
class ProviderDto
{
    use JsonSerializeTrait;

    public $id;
    public $reason_social;
    public $rfc;
    public $email;
    public $cellphone;
    public $phone;
    public $street;
    public $interior_number;
    public $exterior_number;
    public $payment_term;
    public $contact_name;
    public $contact_email;
    public $contact_phone;
    public $fiscal_regimen;
    public $use_cfdi;
    public $payment_method;
    public $payment_format;
    public $cologne;
    public $location;
    public $municipality;
    public $state_country;
    public $country;
    public $postal_code;

    public function __construct(Provider $provider)
    {
        $this->id = $provider->id;
        $this->reason_social = $provider->reason_social;
        $this->rfc = $provider->rfc;
        $this->email = $provider->email;
        $this->cellphone = $provider->cellphone;
        $this->phone = $provider->phone;
        $this->street = $provider->street;
        $this->interior_number = $provider->interior_number;
        $this->exterior_number = $provider->exterior_number;
        $this->payment_term = $provider->payment_term;
        $this->contact_name = $provider->contact_name;
        $this->contact_email = $provider->contact_email;
        $this->contact_phone = $provider->contact_phone;
        $this->fiscal_regimen = new FiscalRegimenDto($provider->fiscalRegimen);
        $this->use_cfdi = new UseCFDIDto($provider->useCFDI);
        $this->payment_method = $provider->paymentMethod ? new PaymentMethodDto($provider->paymentMethod) : '';
        $this->payment_format = $provider->paymentFormat ? new PaymentFormatDto($provider->paymentFormat) : '';
        $this->cologne = new CologneDto($provider->cologne);
        $this->location = $provider->location ? new LocationDto($provider->location) : null;
        $this->municipality = new MunicipalityDto($provider->municipality);
        $this->state_country = new StateCountryDto($provider->stateCountry);
        $this->country = new CountryDto($provider->country);
        $this->postal_code = new PostalCodeDto($provider->postalCode);
    }
}
