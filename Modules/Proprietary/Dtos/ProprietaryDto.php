<?php

namespace Modules\Proprietary\Dtos;
use Modules\Common\Dtos\CologneDto;
use Modules\Common\Dtos\CountryDto;
use Modules\Common\Dtos\FiscalRegimenDto;
use Modules\Common\Dtos\LocationDto;
use Modules\Common\Dtos\MunicipalityDto;
use Modules\Common\Dtos\PaymentFormatDto;
use Modules\Common\Dtos\PaymentMethodDto;
use Modules\Common\Dtos\PostalCodeDto;
use Modules\Common\Dtos\StateCountryDto;
use Modules\Common\Dtos\UseCFDIDto;
use Modules\Proprietary\Models\Proprietary;

/**
 * Proprietary dto
 */
class ProprietaryDto
{
    public $id;
    public $name;
    public $last_name;
    public $identity_document;
    public $address;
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
    public $sex;

    public function __construct(Proprietary $proprietary)
    {
        $this->id = $proprietary->id;
        $this->name = $proprietary->name ?? "";
        $this->last_name = $proprietary->last_name ?? "";
        $this->identity_document = $proprietary->identity_document ?? "";
        $this->address = $proprietary->address ?? "";

        $this->reason_social = $proprietary->reason_social;
        $this->rfc = $proprietary->rfc;
        $this->email = $proprietary->email;
        $this->cellphone = $proprietary->cellphone;
        $this->phone = $proprietary->phone;
        $this->street = $proprietary->street;
        $this->interior_number = $proprietary->interior_number;
        $this->exterior_number = $proprietary->exterior_number;
        $this->payment_term = $proprietary->payment_term;
        $this->contact_name = $proprietary->contact_name;
        $this->contact_email = $proprietary->contact_email;
        $this->contact_phone = $proprietary->contact_phone;
        $this->fiscal_regimen = !empty($proprietary->fiscalRegimen) ? new FiscalRegimenDto($proprietary->fiscalRegimen) : null;
        $this->use_cfdi = !empty($proprietary->useCFDI) ? new UseCFDIDto($proprietary->useCFDI) : null;
        $this->payment_method = $proprietary->paymentMethod ? new PaymentMethodDto($proprietary->paymentMethod) : '';
        $this->payment_format = $proprietary->paymentFormat ? new PaymentFormatDto($proprietary->paymentFormat) : '';
        $this->cologne = !empty($proprietary->cologne) ? new CologneDto($proprietary->cologne) : null;
        $this->location = $proprietary->location ? new LocationDto($proprietary->location) : null;
        $this->municipality = !empty($proprietary->municipality) ?  new MunicipalityDto($proprietary->municipality) : null;
        $this->state_country = !empty($proprietary->stateCountry) ? new StateCountryDto($proprietary->stateCountry) : null;
        $this->country = !empty($proprietary->country) ? new CountryDto($proprietary->country) : null;
        $this->postal_code = !empty($proprietary->postalCode) ? new PostalCodeDto($proprietary->postalCode) : null;
        $this->sex = $proprietary->sex;
    }
}
