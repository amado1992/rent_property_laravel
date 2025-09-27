<?php

namespace Modules\Customer\Dtos;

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
use Modules\Customer\Models\Customer;
use Modules\Order\Dtos\OrderDto;

/**
 * Class CustomerDto
 * @package Modules\Customer\Dtos
 *
 * @OA\Schema (
 *      schema="CustomerDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="reason_social",
 *          description="reason_social",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="rfc",
 *          description="rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cellphone",
 *          description="cellphone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="street",
 *          description="street",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="interior_number",
 *          description="interior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="exterior_number",
 *          description="exterior_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_term",
 *          description="payment_term",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="contact_name",
 *          description="contact_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_email",
 *          description="contact_email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="contact_phone",
 *          description="contact_phone",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="fiscal_regimen",
 *          description="fiscal_regimen",
 *          ref="#/components/schemas/FiscalRegimenDto"
 *      ),
 *      @OA\Property (
 *          property="use_cfdi",
 *          description="use_cfdi",
 *          ref="#/components/schemas/UseCFDIDto"
 *      ),
 *      @OA\Property (
 *          property="payment_method",
 *          description="payment_method",
 *          ref="#/components/schemas/PaymentMethodDto"
 *      ),
 *      @OA\Property (
 *          property="payment_format",
 *          description="payment_format",
 *          ref="#/components/schemas/PaymentFormatDto"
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
class CustomerDto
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
    public $products;
    public $sex;
    public $fullName;
    public $ifeLicenciaCurp;

    public function __construct(Customer $customer)
    {
        $this->id = $customer->id;
        $this->reason_social = $customer->reason_social;
        $this->rfc = $customer->rfc;
        $this->email = $customer->email;
        $this->cellphone = $customer->cellphone;
        $this->phone = $customer->phone;
        $this->street = $customer->street;
        $this->interior_number = $customer->interior_number;
        $this->exterior_number = $customer->exterior_number;
        $this->payment_term = $customer->payment_term;
        $this->contact_name = $customer->contact_name;
        $this->contact_email = $customer->contact_email;
        $this->contact_phone = $customer->contact_phone;
        $this->fiscal_regimen = !empty($customer->fiscalRegimen) ? new FiscalRegimenDto($customer->fiscalRegimen) : null;
        $this->use_cfdi = !empty($customer->useCFDI) ? new UseCFDIDto($customer->useCFDI) : null;
        $this->payment_method = $customer->paymentMethod ? new PaymentMethodDto($customer->paymentMethod) : '';
        $this->payment_format = $customer->paymentFormat ? new PaymentFormatDto($customer->paymentFormat) : '';
        $this->cologne = !empty($customer->cologne) ? new CologneDto($customer->cologne) : null;
        $this->location = $customer->location ? new LocationDto($customer->location) : null;
        $this->municipality = !empty($customer->municipality) ?  new MunicipalityDto($customer->municipality) : null;
        $this->state_country = !empty($customer->stateCountry) ? new StateCountryDto($customer->stateCountry) : null;
        $this->country = !empty($customer->country) ? new CountryDto($customer->country) : null;
        $this->postal_code = !empty($customer->postalCode) ? new PostalCodeDto($customer->postalCode) : null;
        $this->sex = $customer->sex;
        $this->fullName = $customer->full_name == null ? '' : $customer->full_name;
        $this->ifeLicenciaCurp = $customer->ife_licencia_curp == null ? '' : $customer->ife_licencia_curp;

        $products = [];
        foreach ($customer->orderProducts as $value)
            $products[] = new OrderDto($value);

        $this->products = $products;
    }
}
