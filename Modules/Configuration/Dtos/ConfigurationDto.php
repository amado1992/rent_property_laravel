<?php

namespace Modules\Configuration\Dtos;

use Modules\Common\Dtos\CologneDto;
use Modules\Common\Dtos\CountryDto;
use Modules\Common\Dtos\FiscalRegimenDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\LocationDto;
use Modules\Common\Dtos\MunicipalityDto;
use Modules\Common\Dtos\PostalCodeDto;
use Modules\Common\Dtos\StateCountryDto;
use Modules\Common\Models\Cologne;
use Modules\Configuration\Models\Configuration;

class ConfigurationDto
{
    use JsonSerializeTrait;

    public $id;
    public $trade_name;
    public $reason_social;
    public $rfc;
    public $email;
    public $cellphone;
    public $website;
    public $street;
    public $exterior_number;
    public $interior_number;
    public $fiscal_regimen;
    public $cologne;
    public $location;
    public $municipality;
    public $state_country;
    public $country;
    public $postal_code;
    public $photo;
    public $iva_country;

    public function __construct(Configuration $configuration)
    {
        $this->id = $configuration->id;
        $this->trade_name = $configuration->trade_name;
        $this->reason_social = $configuration->reason_social;
        $this->rfc = $configuration->rfc;
        $this->email = $configuration->email;
        $this->cellphone = $configuration->cellphone;
        $this->website = $configuration->website;
        $this->street = $configuration->street;
        $this->exterior_number = $configuration->exterior_number;
        $this->interior_number = $configuration->interior_number;
        $this->fiscal_regimen = new FiscalRegimenDto($configuration->fiscalRegimen);
        $this->cologne = new CologneDto($configuration->cologne);
        $this->location = $configuration->location ? new LocationDto($configuration->location) : null;
        $this->municipality = new MunicipalityDto($configuration->municipality);
        $this->state_country = new StateCountryDto($configuration->stateCountry);
        $this->country = new CountryDto($configuration->country);
        $this->postal_code = new PostalCodeDto($configuration->postalCode);
        $this->photo = $configuration->file ? $configuration->file->url_complete : '';

        $this->iva_country = $configuration->iva_country;
    }
}
