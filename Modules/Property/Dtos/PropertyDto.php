<?php

namespace Modules\Property\Dtos;

use Modules\Common\Dtos\CologneDto;
use Modules\Common\Dtos\CountryDto;
use Modules\Common\Dtos\LocationDto;
use Modules\Common\Dtos\MunicipalityDto;
use Modules\Common\Dtos\PostalCodeDto;
use Modules\Common\Dtos\StateCountryDto;
use Modules\Property\Models\Property;
use Modules\Proprietary\Dtos\ProprietaryDto;

/**
 * Property dto
 */
class PropertyDto
{
    public $id;
    public $name;
    public $address;
    public $description;
    public $status;
    public $maintenance_price;
    public $rental_price;
    public $total_surface;
    public $covered_surface;
    public $parking;
    public $bedroom;
    public $description_bedroom;
    public $half_bathroom;
    public $bathroom;
    public $years_seniority;
    public $proprietors;
    public $typeProperty;
    public $street;
    public $interior_number;
    public $exterior_number;
    public $cologne;
    public $location;
    public $municipality;
    public $state_country;
    public $country;
    public $postal_code;
    public $inline_address;
    public $terrace;
    public $property_number;
    public $number_parking_spaces;
    public $basement_assigned_parking;
    public $name_administration_contact;
    public $phone_administration_contact;
    public $email_administration_contact;
    public $name_lobby_contact;
    public $phone_lobby_contact;
    public $furnished;
    public $includes_internet;
    public $no_pets;
    public $elevators;
    public $integral_kitchen;
    public $security;
    public $playground_area;
    public $gym;
    public $party_room;
    public $multi_purpose_room;
    public $swimming_pool;
    public $folder_name;
    public $any_files;
    public $post_image;
    public $folder_path;

    public function __construct(Property $property)
    {
        $this->id = $property->id;
        $this->name = $property->name ?? "";
        $this->address = $property->address ?? "";
        $this->description = $property->description ?? "";
        $this->typeProperty = $property->typePropertie;

        $this->maintenance_price = $property->maintenance_price ?? "";
        $this->rental_price = !empty($property->rental_price) ? $property->rental_price : 0.00;
        $this->total_surface = !empty($property->total_surface) ? $property->total_surface : 0;
        $this->covered_surface = !empty($property->covered_surface) ? $property->covered_surface : 0;
        $this->parking = !empty($property->parking) ? $property->parking : 0;
        $this->bedroom = !empty($property->bedroom) ? $property->bedroom : 0;
        $this->description_bedroom = $property->description_bedroom ?? "";
        $this->half_bathroom = !empty($property->half_bathroom) ? $property->half_bathroom : 0;
        $this->bathroom = !empty($property->bathroom) ? $property->bathroom : 0;
        $this->years_seniority = !empty($property->years_seniority) ? $property->years_seniority : 0;
        $this->status = $property->status ?? "";
        $this->street = $property->street ?? "";
        $this->interior_number = $property->interior_number ?? "";
        $this->exterior_number = $property->exterior_number ?? "";
        $this->cologne = !empty($property->cologne) ? new CologneDto($property->cologne) : null;
        $this->location = $property->location ? new LocationDto($property->location) : null;
        $this->municipality = !empty($property->municipality) ? new MunicipalityDto($property->municipality) : null;
        $this->state_country = !empty($property->stateCountry) ? new StateCountryDto($property->stateCountry) : null;
        $this->country = !empty($property->country) ? new CountryDto($property->country) : null;
        $this->postal_code = !empty($property->postalCode) ? new PostalCodeDto($property->postalCode) : null;
        $this->inline_address = $property->inline_address;

        $this->terrace = $property->terrace;
        $this->property_number = $property->property_number ?? "";
        $this->number_parking_spaces = $property->number_parking_spaces ?? "";
        $this->basement_assigned_parking = $property->basement_assigned_parking ?? "";
        $this->name_administration_contact = $property->name_administration_contact ?? "";
        $this->phone_administration_contact = $property->phone_administration_contact ?? "";
        $this->email_administration_contact = $property->email_administration_contact ?? "";
        $this->name_lobby_contact = $property->name_lobby_contact ?? "";
        $this->phone_lobby_contact = $property->phone_lobby_contact ?? "";
        $this->furnished = $property->furnished;
        $this->includes_internet = $property->includes_internet;

        $this->no_pets = $property->no_pets;
        $this->elevators = $property->elevators;
        $this->integral_kitchen = $property->integral_kitchen;
        $this->security = $property->security;
        $this->playground_area = $property->playground_area;
        $this->gym = $property->gym;
        $this->party_room = $property->party_room;
        $this->multi_purpose_room = $property->multi_purpose_room;
        $this->swimming_pool = $property->swimming_pool;
        $this->folder_name = $property->folder_name;
        $this->any_files = $property->any_files;
        $this->post_image = $property->post_image;
        $this->folder_path = $property->folder_path;

        $proprietors = [];
        foreach ($property->proprietors as $value) {
            $proprietors[] = new ProprietaryDto($value);
        }

        $this->proprietors = $proprietors;
    }
}
