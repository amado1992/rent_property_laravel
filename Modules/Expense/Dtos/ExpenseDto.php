<?php

namespace Modules\Expense\Dtos;

use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Contract\Dtos\ContractDto;
use Modules\Expense\Models\Expense;
use Modules\Product\Dtos\ProductDto;
use Modules\Provider\Dtos\ProviderDto;

/**
 * Dto
 */
class ExpenseDto
{
    public $id;
    public $folio;
    public $date_created;
    public $amount_money;
    public $contracts_id;
    public $branch_offices_id;
    public $products_id;
    public $providers_id;

    public $contract;
    public $provider;
    public $product;
    public $branchOffices;
    public $observation;
    public $operationType;
    public $operation_type_id;
    public $total_base_currency;
    public $total_target_currency;
    public $fee_base_currency;
    public $fee_target_currency;
    public $percent;
    public $iva_base_currency;
    public $iva_target_currency;
    public $currency_exchange_rates_id;
    public $currencyExchangeRate;
    public $price_with_vat;
    public $price_with_vat_and_fee;
    public $isProjection;
    public $fee_onetime;
    public $total_initial_onetime_expense;
    public $annex;
    public $payment;

    public function __construct(Expense $row)
    {
        $this->id = $row->id;
        $this->folio = $row->folio;
        $this->date_created = $row->date_created;
        $this->contracts_id = $row->contracts_id;
        $this->products_id = $row->products_id;
        $this->providers_id = $row->providers_id;
        $this->branch_offices_id = $row->branch_offices_id;
        $this->amount_money = $row->amount_money;
        $this->observation = $row->observation;

        $this->total_base_currency = $row->total_base_currency;
        $this->total_target_currency = $row->total_target_currency;
        $this->fee_base_currency = $row->fee_base_currency;
        $this->fee_target_currency = $row->fee_target_currency;
        $this->percent = $row->percent;
        $this->iva_base_currency = $row->iva_base_currency;
        $this->iva_target_currency = $row->iva_target_currency;
        $this->currency_exchange_rates_id = $row->currency_exchange_rates_id;

        $this->price_with_vat_and_fee = $row->price_with_vat_and_fee;
        $this->price_with_vat = $row->price_with_vat;
        $this->isProjection = $row->isProjection;
        $this->fee_onetime = $row->fee_onetime;
        $this->total_initial_onetime_expense = $row->total_initial_onetime_expense;

        $this->contract = !empty($row->contract) ? new ContractDto($row->contract) : null;
        $this->provider = !empty($row->provider) ? new ProviderDto($row->provider) : null;
        $this->product = !empty($row->product) ? new ProductDto($row->product) : null;
        $this->branchOffices =  !empty($row->branchOffices) ? new BranchOfficeDto($row->branchOffices) : null;
        $this->operationType = $row->operationType;
        $this->operation_type_id = $row->operation_type_id;
        $this->currencyExchangeRate = $row->currencyExchangeRate;
        $this->annex = $row->annex;
        $this->payment = $row->payment;
    }
}
