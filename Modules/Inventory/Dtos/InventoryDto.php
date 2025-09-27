<?php

namespace Modules\Inventory\Dtos;

use Carbon\Carbon;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Inventory\Models\Inventory;
use Modules\Product\Dtos\ProductDto;

/**
 * Inventory dto
 */
class InventoryDto
{
    public $id;
    public $product_id;
    public $branch_offices_id;
    public $quantity;
    public $folio;
    public $sold;
    public $given;
    public $sales_price;
    public $purchase_price;
    public $revenues;
    public $date_created;

    public $product;
    public $branchOffices;

    public function __construct(Inventory $inventory)
    {
        $this->id = $inventory->id;
        $this->product_id = $inventory->product_id;
        $this->branch_offices_id = $inventory->branch_offices_id;
        $this->quantity = empty($inventory->quantity) ? 0 : $inventory->quantity;
        $this->folio = $inventory->folio;
        $this->given = empty($inventory->given) ? 0 : $inventory->given;
        $this->sold = empty($inventory->sold) ? 0 : $inventory->sold;
        $this->sales_price = $inventory->sales_price;
        $this->purchase_price = $inventory->purchase_price;
        $this->revenues = $inventory->revenues ;

        $formattedDate = $inventory->date_created != null ? (new Carbon($inventory->date_created))->format('Y-m-d') : null;
        $this->date_created = $formattedDate;
        $this->product = new ProductDto($inventory->product);
        $this->branchOffices = new BranchOfficeDto($inventory->branchOffices);
    }
}
