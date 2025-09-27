<?php

namespace Modules\Remission\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Product\Dtos\ProductDto;
use Modules\Remission\Models\RemissionProduct;

/**
 * Class RemissionProductDto
 * @package Modules\Remission\Dtos
 *
 * @OA\Schema (
 *      schema="RemissionProductDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount_piece",
 *          description="amount_piece",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms",
 *          description="amount_kilograms",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product",
 *          description="product",
 *          ref="#/components/schemas/ProductDto"
 *      )
 * )
 */
class RemissionProductDto
{
    use JsonSerializeTrait;

    public $id;
    public $description;
    public $amount_piece;
    public $amount_kilograms;
    public $observations;
    public $product;

    public function __construct(RemissionProduct $remissionProduct)
    {
        $this->id = $remissionProduct->id;
        $this->description = $remissionProduct->description;
        $this->amount_piece = $remissionProduct->amount_piece;
        $this->amount_kilograms = $remissionProduct->amount_kilograms;
        $this->observations = $remissionProduct->observations;
        $this->product = new ProductDto($remissionProduct->product);
    }
}
