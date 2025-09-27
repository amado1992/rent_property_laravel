<?php

namespace Modules\Product\Dtos;

use Modules\Common\Dtos\CatalogueDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\UnitMeasurementDto;
use Modules\Product\Models\Product;
use Modules\Provider\Dtos\ProviderDto;

/**
 * Class ProductDto
 * @package Modules\Product\Dtos
 *
 * @OA\Schema (
 *      schema="ProductDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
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
 *          property="catalogue",
 *          description="catalogue",
 *          ref="#/components/schemas/CatalogueDto"
 *      ),
 *      @OA\Property (
 *          property="unit_measurement",
 *          description="unit_measurement",
 *          ref="#/components/schemas/UnitMeasurementDto"
 *      )
 * )
 */
class ProductDto
{
    use JsonSerializeTrait;

    public $id;

    public $number;
    public $description;
    public $purchase_price;
    public $price_level;
    public $sale_price;
    public $weight;
    public $category;
    public $provider;
    public $catalogue;
    public $unit_measurement;
    public $url_complete;
    public $amount;
    public $tax;
    public $categorys_id;
    public $name;
    public $folder_name;
    public $any_files;
    public $post_image;
    public $folder_path;

    public function __construct(Product $product)
    {
        $this->id = $product->id;
        $this->number = $product->number;
        $this->description = $product->description;
        $this->purchase_price = $product->purchase_price;
        $this->sale_price = $product->sale_price;
        $this->price_level = $product->price_level;
        $this->weight = $product->weight;
        $this->category = $product->category;
        $this->amount = $product->amount;
        $this->tax = $product->tax;
        $this->folder_name = $product->folder_name;
        $this->any_files = $product->any_files;
        $this->post_image = $product->post_image;
        $this->folder_path = $product->folder_path;

        $this->provider = !empty($product->provider) ? new ProviderDto($product->provider) : null;
        $this->catalogue = !empty($product->catalogue) ? new CatalogueDto($product->catalogue) : null;
        $this->unit_measurement = !empty($product->unitMeasurement) ? new UnitMeasurementDto($product->unitMeasurement) : null;
        $this->url_complete = $product->url_complete;
        $this->categorys_id = $product->categorys_id;
        $this->name = $product->name;
    }
}
