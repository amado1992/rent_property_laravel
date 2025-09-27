<?php

namespace Modules\Invoice\Dtos;

use Carbon\Carbon;
use Modules\Invoice\Models\InvoiceService;
use Modules\Product\Dtos\ProductDto;

/**
 * Dto
 */
class InvoiceServiceDto
{
    public $id;
    public $products_id;
    public $invoices_id;
    public $quantity;
    public $folio;
    public $dateCreated;
    public $total_quantity;
    public $total_revenues;
    public $revenues;
    public $sales_price;

    public $product;

    public function __construct(InvoiceService $row)
    {
        $this->id = $row->id;

        $this->invoices_id = $row->invoices_id;
        $this->products_id = $row->products_id;
        $this->quantity = $row->quantity;
        $this->total_quantity =  $row->total_quantity;
        $this->folio = $row->folio;
        $this->revenues = $row->revenues;
        $this->total_revenues = $row->total_revenues;
        $this->sales_price = $row->sales_price;

        $formattedDate = $row->date_created != null ? (new Carbon($row->date_created))->format('Y-m-d') : null;
        $this->dateCreated= $formattedDate;
        $this->product = new ProductDto($row->product);
    }
}
