<?php

namespace Modules\Customer\Models;

use Illuminate\Database\Eloquent\Model as Model;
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
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;

/**
 * Class Customer
 * @package Modules\Customer\Models
 *
 * @OA\Schema (
 *      schema="CreateCustomer",
 *      required={"reason_social", "rfc", "email", "cellphone", "contact_email", "fiscal_regimen_id", "use_cfdi_id",
 *                "payment_method_id", "payment_format_id", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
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
 *          property="fiscal_regimen_id",
 *          description="fiscal_regimen_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="use_cfdi_id",
 *          description="use_cfdi_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_method_id",
 *          description="payment_method_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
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
 *      schema="UpdateCustomer",
 *      required={"reason_social", "rfc", "email", "cellphone", "contact_email", "fiscal_regimen_id", "use_cfdi_id",
 *                "payment_method_id", "payment_format_id", "cologne_id", "location_id", "municipality_id",
 *                "state_country_id", "country_id", "postal_code_id"},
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
 *          property="fiscal_regimen_id",
 *          description="fiscal_regimen_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="use_cfdi_id",
 *          description="use_cfdi_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_method_id",
 *          description="payment_method_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="payment_format_id",
 *          description="payment_format_id",
 *          type="integer",
 *          format="int32"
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
class Customer extends Model
{
    public $table = 'customers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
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

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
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
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id, $rfc)
    {
        return [];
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

    public function products()
    {
        return $this->belongsToMany(Product::class, 'orders', 'customer_id', 'product_id');
    }

    /**
     * The products that belong to the travel.
     */
    public function orderProducts()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
