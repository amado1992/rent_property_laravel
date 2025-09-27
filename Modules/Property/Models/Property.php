<?php

namespace Modules\Property\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\Cologne;
use Modules\Common\Models\Country;
use Modules\Common\Models\Location;
use Modules\Common\Models\Municipality;
use Modules\Common\Models\PostalCode;
use Modules\Common\Models\StateCountry;
use Modules\Common\Models\TypePropertie;
use Modules\Proprietary\Models\Proprietary;
use Modules\Unit\Models\Unit;

class Property extends Model
{
    public $table = 'properties';
    public $appends = ['inline_address', 'any_files', 'post_image', 'folder_path'];

    protected $fillable = [
        'name',
        'description',
        'address',
        'types_properties_id',
        'status',
        'maintenance_price',
        'rental_price',
        'total_surface',
        'covered_surface',
        'parking',
        'bedroom',
        'description_bedroom',
        'half_bathroom',
        'bathroom',
        'years_seniority',
        'street',
        'interior_number',
        'exterior_number',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id',
        'url_file',
        'terrace',
        'property_number',
        'number_parking_spaces',
        'basement_assigned_parking',
        'name_administration_contact',
        'phone_administration_contact',
        'email_administration_contact',
        'name_lobby_contact',
        'phone_lobby_contact',
        'furnished',
        'includes_internet',
        'no_pets',
        'elevators',
        'integral_kitchen',
        'security',
        'playground_area',
        'gym',
        'party_room',
        'multi_purpose_room',
        'swimming_pool',
        'folder_name'
    ];

    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'address' => 'string',
        'types_properties_id' => 'integer',
        'status' => 'string',
        'maintenance_price' => 'string',
        'rental_price' => 'decimal:2',
        'total_surface' => 'integer',
        'covered_surface' => 'integer',
        'parking' => 'integer',
        'bedroom' => 'integer',
        'description_bedroom' => 'string',
        'half_bathroom' => 'integer',
        'bathroom' => 'integer',
        'years_seniority' => 'integer',
        'street' => 'string',
        'interior_number' => 'string',
        'exterior_number' => 'string',
        'cologne_id' => 'integer',
        'location_id' => 'integer',
        'municipality_id' => 'integer',
        'state_country_id' => 'integer',
        'country_id' => 'integer',
        'postal_code_id' => 'integer',
        'url_file' => 'string',
        'terrace' => 'integer',
        'property_number' => 'string',
        'number_parking_spaces' => 'string',
        'basement_assigned_parking' => 'string',
        'name_administration_contact' => 'string',
        'phone_administration_contact' => 'string',
        'email_administration_contact' => 'string',
        'name_lobby_contact' => 'string',
        'phone_lobby_contact' => 'string',
        'furnished' => 'boolean',
        'includes_internet' => 'boolean',
        'no_pets' => 'boolean',
        'elevators' => 'boolean',
        'integral_kitchen' => 'boolean',
        'security' => 'boolean',
        'playground_area' => 'boolean',
        'gym' => 'boolean',
        'party_room' => 'boolean',
        'multi_purpose_room' => 'boolean',
        'swimming_pool' => 'boolean',
        'folder_name' => 'string'
    ];

    /**
     * The proprietors that belong to the property.
     */
    public function proprietors(): BelongsToMany
    {
        return $this->belongsToMany(Proprietary::class, 'proprietary_property', 'properties_id', 'proprietors_id');
    }

    /**
     * Get the property that owns the type propertie.
     */
    public function typePropertie(): BelongsTo
    {
        return $this->belongsTo(TypePropertie::class, 'types_properties_id');
    }

    /**
     * Get the units for the property.
     */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class, 'properties_id');
    }

    public function cologne(): BelongsTo
    {
        return $this->belongsTo(Cologne::class, 'cologne_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function stateCountry(): BelongsTo
    {
        return $this->belongsTo(StateCountry::class, 'state_country_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function postalCode(): BelongsTo
    {
        return $this->belongsTo(PostalCode::class, 'postal_code_id');
    }

    public function getAnyFilesAttribute(): array
    {
        $files = [];

        foreach ($this->anyFiles()->get() as $file) {
            $files[] = [
                'id' => $file->id,
                'url_complete' => Storage::disk('public')->url($file->url),
                'name' => $file->name,
                'url' => $file->url,
                'mime_type' => $file->mime_type,
                'folder_name' => $file->folder_name,
                'post_image' => (boolean)$file->post_image
            ];
        }

        return $files;
    }

    public function getFolderPathAttribute(): string
    {
        $file = $this->anyFiles()->first();
        if (!empty($file)) {
            $directory = dirname($file->url);
            return config('app.url') . Storage::url($directory);
        }

        return "";
    }

    public function getPostImageAttribute(): string
    {
        $file = $this->anyFiles()->where('post_image', '=', true)->first();

        if (!empty($file)) {
            return Storage::disk('public')->url($file->url);
        }

        return "";
    }

    public function getInlineAddressAttribute(): string
    {
        $_postalCode = $this->postalCode()->first();
        $_cologne = $this->cologne()->first();
        $_location = $this->location()->first();
        $_municipality = $this->municipality()->first();
        $_stateCountry = $this->stateCountry()->first();
        $_country = $this->country()->first();


        $postalCode = !empty($_postalCode) ? $_postalCode->code : "";
        $cologne = !empty($_cologne) ? $_cologne->name : "";
        $location = !empty($_location) ? $_location->name : "";
        $municipality = !empty($_municipality) ? $_municipality->name : "";
        $state = !empty($_stateCountry) ? $_stateCountry->name : "";
        $country = !empty($_country) ? $_country->name : "";

        return implode(', ', array_filter([
            // Part 1
            trim(implode(' ', array_filter([
                $this->street,
                $this->exterior_number,
                $this->interior_number ? 'Int. ' . $this->interior_number : ""
            ]))),

            // Part 2
            'Col. ' . $cologne,

            // Part 3
            'CP ' . $postalCode,

            // Part 4 (opcional)
            $location,

            // Part 5
            $municipality,

            // Part 6
            $state,

            // Part 7 (opcional)
            $country
        ]));
    }

    /**
     * The files that belong to the property.
     */
    public function anyFiles(): HasMany
    {
        return $this->hasMany(AnyFile::class, 'properties_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($property) {
            $property->update([
                'folder_name' => 'property_' . $property->id . '_' . now()->format('Y-m-d')
            ]);
        });
    }
}
