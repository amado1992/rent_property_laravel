<?php

namespace Modules\Quotation\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Customer\Dtos\CustomerContactDto;
use Modules\Customer\Dtos\CustomerDto;
use Modules\Quotation\Models\Quotation;

/**
 * Class QuotationDto
 * @package Modules\Quotation\Dtos
 *
 * @OA\Schema (
 *      schema="QuotationDto",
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
 *          property="creation_date",
 *          description="creation_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="expiration_date",
 *          description="expiration_date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="project",
 *          description="project",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="seller",
 *          description="seller",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="status",
 *          description="status",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="total_amount_piece",
 *          description="total_amount_piece",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="total_amount_kilograms",
 *          description="total_amount_kilograms",
 *          type="number",
 *          format="decimal"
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
 *          property="vat_applied",
 *          description="vat_applied",
 *          type="number",
 *          format="decimal"
 *      ),
 *      @OA\Property (
 *          property="retention",
 *          description="retention",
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
 *          property="notes",
 *          description="notes",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="branch_office",
 *          description="branch_office",
 *          ref="#/components/schemas/BranchOfficeDto"
 *      ),
 *      @OA\Property (
 *          property="customer",
 *          description="customer",
 *          ref="#/components/schemas/CustomerDto"
 *      ),
 *      @OA\Property (
 *          property="contact",
 *          description="contact",
 *          ref="#/components/schemas/CustomerContactDto"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/QuotationProductDto")
 *      )
 * )
 */
class QuotationDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $creation_date;
    public $expiration_date;
    public $project;
    public $seller;
    public $status;
    public $total_amount_piece;
    public $total_amount_kilograms;
    public $discount_applied;
    public $subtotal;
    public $vat_applied;
    public $retention;
    public $total;
    public $notes;
    public $observations;
    public $branch_office;
    public $customer;
    public $contact;
    public $products;

    public function __construct(Quotation $quotation)
    {
        $this->id = $quotation->id;
        $this->number = $quotation->number;
        $this->creation_date = $quotation->creation_date;
        $this->expiration_date = $quotation->expiration_date;
        $this->project = $quotation->project;
        $this->seller = $quotation->seller;
        $this->status = $quotation->status;
        $this->total_amount_piece = $quotation->total_amount_piece;
        $this->total_amount_kilograms = $quotation->total_amount_kilograms;
        $this->discount_applied = $quotation->discount_applied;
        $this->subtotal = $quotation->subtotal;
        $this->vat_applied = $quotation->vat_applied;
        $this->retention = $quotation->retention;
        $this->total = $quotation->total;
        $this->notes = $quotation->notes;
        $this->observations = $quotation->observations;
        $this->branch_office = new BranchOfficeDto($quotation->branchOffice);
        $this->customer = new CustomerDto($quotation->customer);
        $this->contact = $quotation->customerContact ? new CustomerContactDto($quotation->customerContact) : null;

        $products = [];
        foreach ($quotation->products as $product) {
            $products[] = new QuotationProductDto($product);
        }
        $this->products = $products;
    }
}
