<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model as Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Modules\Common\Models\AnyFile;
use Modules\Common\Models\Catalogue;
use Modules\Common\Models\UnitMeasurement;
use Modules\Customer\Models\Customer;
use Modules\Inventory\Models\Inventory;
use Modules\Provider\Models\Provider;

/**
 * Class Product
 * @package Modules\Product\Models
 *
 * @OA\Schema (
 *      schema="CreateProduct",
 *      required={"description", "purchase_price", "sale_price", "taxes", "amount", "minimum_amount", "category",
 *                "catalogue_id", "unit_measurement_id"},
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="purchase_price",
 *          description="purchase_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="sale_price",
 *          description="sale_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="taxes",
 *          description="taxes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="minimum_amount",
 *          description="minimum_amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="category",
 *          description="category",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="catalogue_id",
 *          description="catalogue_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement_id",
 *          description="unit_measurement_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 *
 * @OA\Schema (
 *      schema="UpdateProduct",
 *      required={"description", "purchase_price", "sale_price", "taxes", "amount", "minimum_amount", "category",
 *                "catalogue_id", "unit_measurement_id"},
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="purchase_price",
 *          description="purchase_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="sale_price",
 *          description="sale_price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="taxes",
 *          description="taxes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount",
 *          description="amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="minimum_amount",
 *          description="minimum_amount",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="category",
 *          description="category",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="catalogue_id",
 *          description="catalogue_id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement_id",
 *          description="unit_measurement_id",
 *          type="integer",
 *          format="int32"
 *      )
 * )
 */
class Product extends Model
{
    public $table = 'products';
    public $appends = ['inventory', 'sold', 'given', 'any_files', 'post_image', 'folder_path'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'number',
        'description',
        'purchase_price',
        'price_level',
        'sale_price',
        'weight',
        'categorys_id',
        'provider_id',
        'catalogue_id',
        'unit_measurement_id',
        'url_image',
        'amount',
        'tax',
        'name',
        'folder_name'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'number' => 'string',
        'description' => 'string',
        'purchase_price' => 'decimal:2',
        'price_level' => 'integer',
        'sale_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'categorys_id' => 'integer',
        'provider_id' => 'integer',
        'catalogue_id' => 'integer',
        'unit_measurement_id' => 'integer',
        'url_image' => 'string',
        'amount' => 'integer',
        'tax' => 'decimal:2',
        'name' => 'string',
        'folder_name' => 'string'
    ];

    /**
     * Validation rules
     *
     * @param $id
     * @return array
     */
    public static function rules($id): array
    {
        return [];
    }

    public function catalogue(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Catalogue::class, 'catalogue_id');
    }

    public function unitMeasurement(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(UnitMeasurement::class, 'unit_measurement_id');
    }

    /**
     * The customers that belong to the product.
     */
    public function customers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'orders', 'product_id', 'customer_id');
    }

    /**
     * Get the inventories for the product.
     */
    public function inventories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventory::class, 'product_id');
    }

    public function provider(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorys_id');
    }

    /**
     * @return int
     */
    protected function getInventoryAttribute(): int
    {
        $countInInventory = 0;

        if ($this->inventories()->count() > 0) {
            foreach ($this->inventories as $value) {

                $countInInventory += (int)$value->quantity;
            }
        } else {
            $countInInventory = (int)$this->amount;
        }

        return $countInInventory;
    }

    protected function getSoldAttribute(): int
    {
        $sold = 0;

        if ($this->inventories()->count() > 0) {
            foreach ($this->inventories as $value) {
                $sold += (int)$value->sold;
            }
        }

        return $sold;
    }

    protected function getGivenAttribute(): int
    {
        $given = 0;

        if ($this->inventories()->count() > 0) {
            foreach ($this->inventories as $value) {
                $given += (int)$value->given;
            }
        }

        return $given;
    }

    /**
     * The files that belong to the product.
     */
    public function anyFiles(): HasMany
    {
        return $this->hasMany(AnyFile::class, 'products_id');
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

    public static function boot()
    {
        parent::boot();

        static::created(function ($product) {
            $start = 'P';
            $product->number = createUniqueCode($start, $product->id);
            $product->folder_name = 'product_' . $product->number . '_' . now()->format('Y-m-d');
            $product->save();
        });
    }
}
