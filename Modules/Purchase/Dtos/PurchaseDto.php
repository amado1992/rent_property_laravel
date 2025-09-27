<?php

namespace Modules\Purchase\Dtos;

use Modules\Common\Dtos\BillDto;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Common\Dtos\PaymentFormatDto;
use Modules\Provider\Dtos\ProviderDto;
use Modules\Purchase\Models\Purchase;
use Modules\Quotation\Dtos\QuotationDto;
use Modules\User\Dtos\UserDto;

/**
 * Class PurchaseDto
 * @package Modules\Purchase\Dtos
 *
 * @OA\Schema (
 *      schema="PurchaseDto",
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
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date"
 *      ),
 *      @OA\Property (
 *          property="ticket_type",
 *          description="ticket_type",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="currency",
 *          description="currency",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_way",
 *          description="payment_way",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="payment_date",
 *          description="payment_date",
 *          type="string",
 *          format="date"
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
 *          property="total_paid",
 *          description="total_paid",
 *          type="number",
 *          format="number"
 *      ),
 *      @OA\Property (
 *          property="payment_status",
 *          description="payment_status",
 *          type="string"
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
 *          property="branch_office",
 *          description="branch_office",
 *          ref="#/components/schemas/BranchOfficeDto"
 *      ),
 *      @OA\Property (
 *          property="quotation",
 *          description="quotation",
 *          ref="#/components/schemas/QuotationDto"
 *      ),
 *      @OA\Property (
 *          property="payment_format",
 *          description="payment_format",
 *          ref="#/components/schemas/PaymentFormatDto"
 *      ),
 *      @OA\Property (
 *          property="provider",
 *          description="provider",
 *          ref="#/components/schemas/ProviderDto"
 *      ),
 *      @OA\Property (
 *          property="user_employee",
 *          description="user_employee",
 *          ref="#/components/schemas/UserDto"
 *      ),
 *      @OA\Property (
 *          property="user_authorize",
 *          description="user_authorize",
 *          ref="#/components/schemas/UserDto"
 *      ),
 *      @OA\Property (
 *          property="bill",
 *          description="bill",
 *          ref="#/components/schemas/BillDto"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/PurchaseProductDto")
 *      )
 * )
 */
class PurchaseDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $date;
    public $ticket_type;
    public $currency;
    public $payment_way;
    public $payment_date;
    public $discount_applied;
    public $subtotal;
    public $vat_applied;
    public $total;
    public $total_paid;
    public $payment_status;
    public $status;
    public $observations;
    public $branch_office;
    public $quotation;
    public $payment_format;
    public $provider;
    public $user_employee;
    public $user_authorize;
    public $bill;
    public $products;

    public function __construct(Purchase $purchase)
    {
        $this->id = $purchase->id;
        $this->number = $purchase->number;
        $this->date = $purchase->date;
        $this->ticket_type = $purchase->ticket_type;
        $this->currency = $purchase->currency;
        $this->payment_way = $purchase->payment_way;
        $this->payment_date = $purchase->payment_date;
        $this->discount_applied = $purchase->discount_applied;
        $this->subtotal = $purchase->subtotal;
        $this->vat_applied = $purchase->vat_applied;
        $this->total = $purchase->total;
        $this->total_paid = $purchase->total_paid;
        $this->payment_status = $purchase->payment_status;
        $this->status = $purchase->status;
        $this->observations = $purchase->observations;
        $this->branch_office = new BranchOfficeDto($purchase->branchOffice);
        $this->quotation = $purchase->quotation ? new QuotationDto($purchase->quotation) : null;
        $this->payment_format = $purchase->paymentFormat ? new PaymentFormatDto($purchase->paymentFormat) : null;
        $this->provider = $purchase->provider ? new ProviderDto($purchase->provider) : null;
        $this->user_employee = new UserDto($purchase->userEmployee);
        $this->user_authorize = new UserDto($purchase->userAuthorize);
        $this->bill = $purchase->bill ? new BillDto($purchase->bill) : null;

        $products = [];
        foreach ($purchase->products as $product) {
            $products[] = new PurchaseProductDto($product);
        }
        $this->products = $products;
    }
}
