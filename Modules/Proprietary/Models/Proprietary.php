<?php

namespace Modules\Proprietary\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\Cologne;
use Modules\Common\Models\Country;
use Modules\Common\Models\FiscalRegimen;
use Modules\Common\Models\Location;
use Modules\Common\Models\Municipality;
use Modules\Common\Models\PaymentFormat;
use Modules\Common\Models\PaymentMethod;
use Modules\Common\Models\PostalCode;
use Modules\Common\Models\StateCountry;
use Modules\Common\Models\UseCFDI;
use Modules\Property\Models\Property;

class Proprietary extends Model
{
    public $table = 'proprietors';

    protected $fillable = [
        'reason_social',
        'rfc',
        'email',
        'cellphone',
        'phone',
        'street',
        'interior_number',
        'exterior_number',
        'payment_term',
        'contact_name',
        'contact_email',
        'contact_phone',
        'fiscal_regimen_id',
        'use_cfdi_id',
        'payment_method_id',
        'payment_format_id',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id'
    ];

    protected $casts = [
        'name' => 'string',
        'last_name' => 'string',
        'identity_document' => 'string',
        'address' => 'string',
        'sex' => 'string',
        'id' => 'integer',
        'reason_social' => 'string',
        'rfc' => 'string',
        'email' => 'string',
        'cellphone' => 'string',
        'phone' => 'string',
        'street' => 'string',
        'interior_number' => 'string',
        'exterior_number' => 'string',
        'payment_term' => 'integer',
        'contact_name' => 'string',
        'contact_email' => 'string',
        'contact_phone' => 'string',
        'fiscal_regimen_id' => 'integer',
        'use_cfdi_id' => 'integer',
        'payment_method_id' => 'integer',
        'payment_format_id' => 'integer',
        'cologne_id' => 'integer',
        'location_id' => 'integer',
        'municipality_id' => 'integer',
        'state_country_id' => 'integer',
        'country_id' => 'integer',
        'postal_code_id' => 'integer'
    ];

    /**
     * The properties that belong to the proprietary.
     */
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'proprietary_property', 'proprietors_id', 'properties_id');
    }

    public function fiscalRegimen()
    {
        return $this->belongsTo(FiscalRegimen::class, 'fiscal_regimen_id');
    }

    public function useCFDI()
    {
        return $this->belongsTo(UseCFDI::class, 'use_cfdi_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function paymentFormat()
    {
        return $this->belongsTo(PaymentFormat::class, 'payment_format_id');
    }

    public function cologne()
    {
        return $this->belongsTo(Cologne::class, 'cologne_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function stateCountry()
    {
        return $this->belongsTo(StateCountry::class, 'state_country_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function postalCode()
    {
        return $this->belongsTo(PostalCode::class, 'postal_code_id');
    }

}
