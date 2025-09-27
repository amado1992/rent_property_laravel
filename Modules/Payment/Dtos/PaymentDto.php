<?php

namespace Modules\Payment\Dtos;

use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Dtos\PaymentFormatDto;
use Modules\CompanyAnnex\Dtos\CompanyAnnexDto;
use Modules\Contract\Dtos\ContractDto;
use Modules\Expense\Dtos\ExpenseDto;
use Modules\Payment\Models\Payment;

/**
 * Dto
 */
class PaymentDto
{
    public $id;
    public $folio;
    public $date_created;
    public $payment_term;
    public $mode_id;
    public $url_file;
    public $observation;
    public $contracts_id;
    public $payment_formats_id;

    public $contract;
    public $paymentFormat;
    public $expiration_start_date;
    public $expiration_end_date;
    public $amount_money;
    public $branch_offices_id;
    public $branchOffices;
    public $url_complete;
    public $annex;
    public $annexes_id;
    public $mode;
    public $paid_date;
    public $payment_invoice_number;
    public $currencyExchangeRate;
    public $projection_date;
    public $projection_amount_money;
    public $expenses_id;
    public $expense;
    public $folder_name;
    public $any_files;
    public $post_image;
    public $folder_path;
    public $was_projection;
    public function __construct(Payment $row)
    {
        $this->id = $row->id;
        $this->folio = $row->folio;
        $this->date_created= $row->date_created;

        $this->payment_term = $row->payment_term;
        $this->observation = $row->observation ?? "";
        $this->contracts_id = $row->contracts_id;
        $this->payment_formats_id = $row->payment_formats_id;
        $this->mode_id = $row->mode_id;
        $this->url_file = $row->url_file;
        $this->branch_offices_id = $row->branch_offices_id;
        $this->expiration_start_date = $row->expiration_start_date;
        $this->expiration_end_date = $row->expiration_end_date;
        $this->amount_money = $row->amount_money;
        $this->url_complete = $row->url_complete;
        $this->annexes_id = $row->annexes_id;
        $this->paid_date = $row->paid_date;
        $this->payment_invoice_number = $row->payment_invoice_number;
        $this->projection_date = $row->projection_date;
        $this->projection_amount_money = $row->projection_amount_money;
        $this->expenses_id = $row->expenses_id;
        $this->folder_name = $row->folder_name;
        $this->any_files = $row->any_files;
        $this->post_image = $row->post_image;
        $this->folder_path = $row->folder_path;
        $this->was_projection = $row->was_projection;

        $this->contract = !empty($row->contract) ? new ContractDto($row->contract) : null;
        $this->paymentFormat = !empty($row->paymentFormat) ? new PaymentFormatDto($row->paymentFormat) : null;
        $this->branchOffices = !empty($row->branchOffices) ? new BranchOfficeDto($row->branchOffices) : null;
        $this->annex = !empty($row->annex) ? new CompanyAnnexDto($row->annex) : null;
        $this->mode = $row->mode;
        $this->currencyExchangeRate = $row->currencyExchangeRate;
        $this->expense = !empty($row->expense) ? new ExpenseDto($row->expense) : null;
    }
}
