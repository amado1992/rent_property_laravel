<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Inventory\Models\Inventory;
use Modules\Order\Models\Order;
use Modules\Purchase\Models\Purchase;
use Modules\User\Models\User;

/**
 * @OA\Schema (
 *      schema="CreateBranchOffice",
 *      required={"name", "serial", "email", "phone", "whatsapp", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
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
 *          property="reference",
 *          description="reference",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cologne_id",
 *          description="cologne_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="location_id",
 *          description="location_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="municipality_id",
 *          description="municipality_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="state_country_id",
 *          description="state_country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="country_id",
 *          description="country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="postal_code_id",
 *          description="postal_code_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateBranchOffice",
 *      required={"name", "serial", "email", "phone", "whatsapp", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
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
 *          property="reference",
 *          description="reference",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="cologne_id",
 *          description="cologne_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="location_id",
 *          description="location_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="municipality_id",
 *          description="municipality_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="state_country_id",
 *          description="state_country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="country_id",
 *          description="country_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="postal_code_id",
 *          description="postal_code_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class BranchOffice extends Model
{
    use SoftDeletes;

    public $table = 'branch_offices';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'name',
        'serial',
        'email',
        'phone',
        'whatsapp',
        'street',
        'exterior_number',
        'interior_number',
        'cologne_id',
        'location_id',
        'municipality_id',
        'state_country_id',
        'country_id',
        'postal_code_id'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'name' => 'string',
        'serial' => 'string',
        'email' => 'string',
        'phone' => 'string',
        'whatsapp' => 'string',
        'street' => 'string',
        'exterior_number' => 'string',
        'interior_number' => 'string',
        'cologne_id' => 'integer',
        'location_id' => 'integer',
        'municipality_id' => 'integer',
        'state_country_id' => 'integer',
        'country_id' => 'integer',
        'postal_code_id' => 'integer'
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
                'name' => 'required|unique:branch_offices,name,NULL,id,deleted_at,NULL',
                'serial' => 'required|unique:branch_offices,serial,NULL,id,deleted_at,NULL',
                'email' => 'required|email|unique:branch_offices,email,NULL,id,deleted_at,NULL',
                'phone' => 'required|unique:branch_offices,phone,NULL,id,deleted_at,NULL',
                'whatsapp' => 'required|unique:branch_offices,whatsapp,NULL,id,deleted_at,NULL',
                'cologne_id' => 'required|exists:colognes,id',
                'location_id' => 'present|nullable|exists:locations,id',
                'municipality_id' => 'required|exists:municipalities,id',
                'state_country_id' => 'required|exists:states_countries,id',
                'country_id' => 'required|exists:countries,id',
                'postal_code_id' => 'required|exists:postal_codes,id'
            ];
        } else {
            return [
                'name' => 'required|unique:branch_offices,name,' . $id . ',id,deleted_at,NULL',
                'serial' => 'required|unique:branch_offices,serial,' . $id . ',id,deleted_at,NULL',
                'email' => 'required|email|unique:branch_offices,email,' . $id . ',id,deleted_at,NULL',
                'phone' => 'required|unique:branch_offices,phone,' . $id . ',id,deleted_at,NULL',
                'whatsapp' => 'required|unique:branch_offices,whatsapp,' . $id . ',id,deleted_at,NULL',
                'cologne_id' => 'required|exists:colognes,id',
                'location_id' => 'present|nullable|exists:locations,id',
                'municipality_id' => 'required|exists:municipalities,id',
                'state_country_id' => 'required|exists:states_countries,id',
                'country_id' => 'required|exists:countries,id',
                'postal_code_id' => 'required|exists:postal_codes,id'
            ];
        }
    }

    public function cologne(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Cologne::class, 'cologne_id');
    }

    public function location(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function municipality(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Municipality::class, 'municipality_id');
    }

    public function stateCountry(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(StateCountry::class, 'state_country_id');
    }

    public function country(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function postalCode(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PostalCode::class, 'postal_code_id');
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class, 'branch_office_id');
    }

    public function orders(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Order::class, 'branch_offices_id');
    }

    /**
     * Get the inventories for the branch offices.
     */
    public function inventories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventory::class, 'branch_offices_id');
    }

    public function purchases(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Purchase::class, 'branch_office_id');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($branchOffice) {
            $start = 'S';
            $branchOffice->number = createUniqueCode($start, $branchOffice->id);
            $branchOffice->save();
        });

        static::deleted(function ($branchOffice) {
            $branchOffice->name = time() . '::' . $branchOffice->name;
            $branchOffice->serial = time() . '::' . $branchOffice->serial;
            $branchOffice->email = time() . '::' . $branchOffice->email;
            $branchOffice->phone = time() . '::' . $branchOffice->phone;
            $branchOffice->whatsapp = time() . '::' . $branchOffice->whatsapp;
            $branchOffice->save();
        });
    }
}
