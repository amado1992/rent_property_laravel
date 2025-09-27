<?php

namespace Modules\Contract\Dtos;

use Carbon\Carbon;
use Modules\Contract\Models\ContractServiceProduct;
use Modules\Product\Dtos\ProductDto;

/**
 * Dto
 */
class ContractServiceProductDto
{
    public $id;
    public $products_id;
    public $contracts_id;
    public $price;
    public $amount;
    public $tax;
    public $total;
    public $date_created;
    public $product;
    public function __construct(ContractServiceProduct $row)
    {
        $this->id = $row->id;
        $this->contracts_id = $row->contracts_id;
        $this->products_id = $row->products_id;
        $this->price =  $row->price;
        $this->amount = $row->amount;
        $this->tax = $row->tax;
        $this->total = $row->total;

        $formattedDate = $row->date_created != null ? (new Carbon($row->date_created))->format('Y-m-d') : null;
        $this->date_created = $formattedDate;
        $this->product = new ProductDto($row->product);
    }
}
