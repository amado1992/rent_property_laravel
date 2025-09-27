<?php

namespace Modules\Invoice\Dtos;

use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\PaymentFormatDto;
use Modules\Contract\Dtos\ContractDto;
use Modules\Invoice\Models\Invoice;

/**
 * Class InvoiceDto
 **/
class InvoiceDto
{
    public $id;
    public $folio;
    public $date_created;
    public $payment_term;
    public $observation;
    public $contracts_id;
    public $payment_formats_id;
    public $branch_offices_id;

    public $contract;
    public $paymentFormat;
    public $branchOffices;
    public $products;
    public function __construct(Invoice $row)
    {
        $this->id = $row->id;
        $this->folio = $row->folio;
        $this->date_created= $row->date_created;

        $this->payment_term = $row->payment_term;
        $this->observation = $row->observation ?? "";
        $this->contracts_id = $row->contracts_id;
        $this->payment_formats_id = $row->payment_formats_id;
        $this->branch_offices_id = $row->branch_offices_id;

        $this->contract = !empty($row->contract) ? new ContractDto($row->contract) : null;
        $this->paymentFormat = !empty($row->paymentFormat) ? new PaymentFormatDto($row->paymentFormat) : null;
        $this->branchOffices = !empty($row->branchOffices) ? new BranchOfficeDto($row->branchOffices) : null;

        $products = [];
        foreach ($row->invoiceService() as $value)
            $products[] = new InvoiceServiceDto($value);

        $this->products = $products;
    }
}
