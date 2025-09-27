<?php

namespace Modules\Quotation\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Product\Dtos\ProductDto;
use Modules\Quotation\Models\QuotationProduct;

/**
 * Class QuotationProductDto
 * @package Modules\Quotation\Dtos
 *
 * @OA\Schema (
 *      schema="QuotationProductDto",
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
 *          property="text_long",
 *          description="text_long",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="amount_piece",
 *          description="amount_piece",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms",
 *          description="amount_kilograms",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="percent",
 *          description="percent",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="price",
 *          description="price",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="discount",
 *          description="discount",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="discount_applied",
 *          description="discount_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal",
 *          description="subtotal",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat",
 *          description="vat",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="decimal"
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
class QuotationProductDto
{
    use JsonSerializeTrait;

    public $id;
    public $description;
    public $text_long;
    public $amount_piece;
    public $amount_kilograms;
    public $percent;
    public $price;
    public $discount;
    public $discount_applied;
    public $subtotal;
    public $vat;
    public $vat_applied;
    public $total;
    public $observations;
    public $product;

    public function __construct(QuotationProduct $quotationProduct)
    {
        $this->id = $quotationProduct->id;
        $this->description = $quotationProduct->description;
        $this->text_long = $quotationProduct->text_long;
        $this->amount_piece = $quotationProduct->amount_piece;
        $this->amount_kilograms = $quotationProduct->amount_kilograms;
        $this->percent = $quotationProduct->percent;
        $this->price = $quotationProduct->price;
        $this->discount = $quotationProduct->discount;
        $this->discount_applied = $quotationProduct->discount_applied;
        $this->subtotal = $quotationProduct->subtotal;
        $this->vat = $quotationProduct->vat;
        $this->vat_applied = $quotationProduct->vat_applied;
        $this->total = $quotationProduct->total;
        $this->observations = $quotationProduct->observations;
        $this->product = new ProductDto($quotationProduct->product);
    }
}
