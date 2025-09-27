<?php

namespace Modules\Order\Dtos;

use Carbon\Carbon;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Customer\Dtos\CustomerDto;
use Modules\Order\Models\Order;
use Modules\Product\Dtos\ProductDto;
use Modules\User\Dtos\UserDto;

/**
 * Order dto
 */
class OrderDto
{
    use JsonSerializeTrait;

    public $customerId;
    public $productId;
    public $branchOfficesId;
    public $quantity;
    public $folio;
    public $dateCreated;

    public $product;
    public $branchOffices;

    public function __construct(Order $order)
    {
        $this->id = $order->id;

        $this->customerId = $order->customer_id;
        $this->productId = $order->product_id;
        $this->branchOfficesId = $order->branch_offices_id;
        $this->quantity = $order->quantity;
        $this->folio = $order->folio;

        $formattedDate = $order->date_created != null ? (new Carbon($order->date_created))->format('Y-m-d') : null;
        $this->dateCreated= $formattedDate;
        $this->product = new ProductDto($order->product);
        $this->branchOffices = new BranchOfficeDto($order->branchOffices);
    }
}
