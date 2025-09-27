<?php

namespace Modules\Configuration\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Common\Models\Cologne;
use Modules\Common\Models\Country;
use Modules\Common\Models\FiscalRegimen;
use Modules\Common\Models\Location;
use Modules\Common\Models\Municipality;
use Modules\Common\Models\PostalCode;
use Modules\Common\Models\StateCountry;
use Modules\Common\Models\StoreFile;

class Configuration extends Model
{
    use SoftDeletes;

    public $table = 'configurations';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'trade_name',
        'reason_social',
        'rfc',
        'email',
        'cellphone',
        'website',
        'street',
        'exterior_number',
        'interior_number',
        'fiscal_regimen_id',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id',
        'iva_country'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'trade_name' => 'string',
        'reason_social' => 'string',
        'rfc' => 'string',
        'email' => 'string',
        'cellphone' => 'string',
        'website' => 'string',
        'street' => 'string',
        'exterior_number' => 'string',
        'interior_number' => 'string',
        'fiscal_regimen_id' => 'integer',
        'cologne_id' => 'integer',
        'location_id' => 'integer',
        'municipality_id' => 'integer',
        'state_country_id' => 'integer',
        'country_id' => 'integer',
        'postal_code_id' => 'integer',
        'iva_country' => 'decimal:2'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id)
    {
        if (!$id) {
            return [
                'trade_name' => 'required',
                'reason_social' => 'required',
                'rfc' => 'required',
                'email' => 'required|email',
                'cellphone' => 'required',
                'website' => 'required',
                'street' => 'required',
                'exterior_number' => 'required',
                'fiscal_regimen_id' => 'required|exists:fiscal_regimens,id',
                'cologne_id' => 'required|exists:colognes,id',
                'location_id' => 'present|nullable|exists:locations,id',
                'municipality_id' => 'required|exists:municipalities,id',
                'state_country_id' => 'required|exists:states_countries,id',
                'country_id' => 'required|exists:countries,id',
                'postal_code_id' => 'required|exists:postal_codes,id',
                'temporary_file_id' => 'present|nullable|exists:temporary_files,id'
            ];
        } else {
            return [
                'trade_name' => 'required',
                'reason_social' => 'required',
                'rfc' => 'required',
                'email' => 'required|email',
                'cellphone' => 'required',
                'website' => 'required',
                'street' => 'required',
                'exterior_number' => 'required',
                'fiscal_regimen_id' => 'required|exists:fiscal_regimens,id',
                'cologne_id' => 'required|exists:colognes,id',
                'location_id' => 'present|nullable|exists:locations,id',
                'municipality_id' => 'required|exists:municipalities,id',
                'state_country_id' => 'required|exists:states_countries,id',
                'country_id' => 'required|exists:countries,id',
                'postal_code_id' => 'required|exists:postal_codes,id',
                'temporary_file_id' => 'present|nullable|exists:temporary_files,id'
            ];
        }
    }

    public function fiscalRegimen()
    {
        return $this->belongsTo(FiscalRegimen::class, 'fiscal_regimen_id');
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

    public function file()
    {
        return $this->morphOne(StoreFile::class, 'model');
    }
}
