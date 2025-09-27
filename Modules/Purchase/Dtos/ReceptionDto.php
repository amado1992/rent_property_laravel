<?php

namespace Modules\Purchase\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Purchase\Models\Reception;
use Modules\User\Dtos\UserDto;

/**
 * Class ReceptionDto
 * @package Modules\Purchase\Dtos
 *
 * @OA\Schema (
 *      schema="ReceptionDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="document_number",
 *          description="document_number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="delivery_method",
 *          description="delivery_method",
 *          type="string"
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
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="total",
 *          description="total",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="status",
 *          description="status",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="purchase",
 *          description="purchase",
 *          ref="#/components/schemas/PurchaseDto"
 *      ),
 *      @OA\Property (
 *          property="user_authorize",
 *          description="user_authorize",
 *          ref="#/components/schemas/UserDto"
 *      )
 * )
 */
class ReceptionDto
{
    use JsonSerializeTrait;

    public $id;
    public $date;
    public $document_number;
    public $delivery_method;
    public $discount_applied;
    public $subtotal;
    public $vat_applied;
    public $total;
    public $status;
    public $observations;
    public $purchase;
    public $user_authorize;

    public function __construct(Reception $reception)
    {
        $this->id = $reception->id;
        $this->date = $reception->date;
        $this->document_number = $reception->document_number;
        $this->delivery_method = $reception->delivery_method;
        $this->discount_applied = $reception->discount_applied;
        $this->subtotal = $reception->subtotal;
        $this->vat_applied = $reception->vat_applied;
        $this->total = $reception->total;
        $this->status = $reception->status;
        $this->observations = $reception->observations;
        $this->purchase = new PurchaseDto($reception->purchase);
        $this->user_authorize = new UserDto($reception->userAuthorize);
    }
}
