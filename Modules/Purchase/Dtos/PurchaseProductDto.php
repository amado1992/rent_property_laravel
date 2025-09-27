<?php

namespace Modules\Purchase\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Product\Dtos\ProductDto;
use Modules\Provider\Dtos\ProviderDto;
use Modules\Purchase\Models\PurchaseProduct;

/**
 * Class PurchaseProductDto
 * @package Modules\Purchase\Dtos
 *
 * @OA\Schema (
 *      schema="PurchaseProductDto",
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
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms",
 *          description="amount_kilograms",
 *          type="number",
 *          format="decimal"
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
 *          type="integer",
 *          format="int32"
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
 *          property="amount_piece_received",
 *          description="amount_piece_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="amount_kilograms_received",
 *          description="amount_kilograms_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="discount_applied_received",
 *          description="discount_applied_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="subtotal_received",
 *          description="subtotal_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="vat_applied_received",
 *          description="vat_applied_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="total_received",
 *          description="total_received",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="observations_received",
 *          description="observations_received",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="product",
 *          description="product",
 *          ref="#/components/schemas/ProductDto"
 *      ),
 *      @OA\Property (
 *          property="provider",
 *          description="provider",
 *          ref="#/components/schemas/ProviderDto"
 *      )
 * )
 */
class PurchaseProductDto
{
    use JsonSerializeTrait;

    public $id;
    public $description;
    public $amount_piece;
    public $amount_kilograms;
    public $price;
    public $discount;
    public $discount_applied;
    public $subtotal;
    public $vat;
    public $vat_applied;
    public $total;
    public $observations;
    public $amount_piece_received;
    public $amount_kilograms_received;
    public $discount_applied_received;
    public $subtotal_received;
    public $vat_applied_received;
    public $total_received;
    public $observations_received;
    public $product;
    public $provider;

    public function __construct(PurchaseProduct $purchaseProduct)
    {
        $this->id = $purchaseProduct->id;
        $this->description = $purchaseProduct->description;
        $this->amount_piece = $purchaseProduct->amount_piece;
        $this->amount_kilograms = $purchaseProduct->amount_kilograms;
        $this->price = $purchaseProduct->price;
        $this->discount = $purchaseProduct->discount;
        $this->discount_applied = $purchaseProduct->discount_applied;
        $this->subtotal = $purchaseProduct->subtotal;
        $this->vat = $purchaseProduct->vat;
        $this->vat_applied = $purchaseProduct->vat_applied;
        $this->total = $purchaseProduct->total;
        $this->observations = $purchaseProduct->observations;
        $this->amount_piece_received = $purchaseProduct->amount_piece_received;
        $this->amount_kilograms_received = $purchaseProduct->amount_kilograms_received;
        $this->discount_applied_received = $purchaseProduct->discount_applied_received;
        $this->subtotal_received = $purchaseProduct->subtotal_received;
        $this->vat_applied_received = $purchaseProduct->vat_applied_received;
        $this->total_received = $purchaseProduct->total_received;
        $this->observations_received = $purchaseProduct->observations_received;
        $this->product = $purchaseProduct->product ? new ProductDto($purchaseProduct->product) : null;
        $this->provider = $purchaseProduct->provider ? new ProviderDto($purchaseProduct->provider) : null;
    }
}
