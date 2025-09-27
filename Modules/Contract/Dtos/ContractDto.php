<?php

namespace Modules\Contract\Dtos;

use Modules\CompanyAnnex\Dtos\CompanyAnnexDto;
use Modules\Contract\Models\Contract;
use Modules\Customer\Dtos\CustomerDto;

/**
 * Dto
 */
class ContractDto
{
    public $id;
    public $folio;
    public $date_created;
    public $lease_start_date;
    public $lease_end_date;
    public $status;
    public $rental_price;
    public $payment_term;
    public $url_file;
    public $deleted;

    public $customer;
    public $paymentFormat;
    public $property;
    public $typesLeases;

    public $customers_id;
    public $properties_id;
    public $types_leases_id;
    public $payment_formats_id;
    public $products;

    public $legal_policy;
    public $fee;
    public $total_initial_onetime_expense;
    public $guarantee_deposit;
    public $guarantee_deposit_proprietary;
    public $include_first_payment_receipt;
    public $total_services_products;
    public $total_monthly_expense;
    public $subtotal_monthly_expense_without_tax;
    public $total_tax;
    public $total_final_expense;
    public $url_complete;
    public $lease_period;
    public $percent;
    public $fee_onetime;
    public $internet;
    public $iva;
    public $extra_expense;

    public $guarantee_deposit_fee;
    public $no_pets;
    public $elevators;
    public $integral_kitchen;
    public $security;
    public $playground_area;
    public $gym;
    public $party_room;
    public $multi_purpose_room;
    public $swimming_pool;
    public $rental_price_vat_included;
    public $guarantee_deposit_vat_included;
    public $guarantee_deposit_proprietary_vat_included;
    public $legal_policy_vat_included;
    public $template;
    public $note;
    public $will_renew;
    public $use_custom_folio;
    public $custom_folio;
    public $surplus;
    public $guarantee_deposit_percent;
    public $total_guarantee_deposit;
    public $total_guarantee_deposit_proprietary;
    public $guarantee_deposit_proprietary_fee;
    public $companies_id;
    public $company;
    public $contract_no;
    public $payment_lease_agreement_month_one;
    public $payment_lease_agreement_each_month;
    public $payment_comments;
    public $signed_with_owner;
    public $company_no;
    public $annex;
    public $mi_x;
    public $folder_name;
    public $any_files;
    public $post_image;
    public $folder_path;

    public function __construct(Contract $row)
    {
        $this->id = $row->id;
        $this->folio = $row->folio;
        $this->date_created = $row->date_created;
        $this->lease_start_date = $row->lease_start_date;
        $this->lease_end_date = $row->lease_end_date;
        $this->status = $row->status;
        $this->rental_price = $row->rental_price;
        $this->payment_term = $row->payment_term;
        $this->url_file = $row->url_file;
        $this->deleted = $row->deleted;

        $this->customer = !empty($row->customer) ? new CustomerDto($row->customer) : null;
        $this->paymentFormat = $row->paymentFormat;
        $this->property = $row->property;
        $this->typesLeases = $row->typesLeases;

        $this->customers_id = $row->customers_id;
        $this->properties_id = $row->properties_id;
        $this->types_leases_id = $row->types_leases_id;
        $this->payment_formats_id = $row->payment_formats_id;

        $this->legal_policy = $row->legal_policy;
        $this->fee = $row->fee;
        $this->total_initial_onetime_expense = $row->total_initial_onetime_expense;
        $this->guarantee_deposit = $row->guarantee_deposit;
        $this->guarantee_deposit_proprietary = $row->guarantee_deposit_proprietary;
        $this->include_first_payment_receipt = $row->include_first_payment_receipt;
        $this->total_services_products = $row->total_services_products;
        $this->total_monthly_expense = $row->total_monthly_expense;
        $this->subtotal_monthly_expense_without_tax = $row->subtotal_monthly_expense_without_tax;
        $this->total_tax = $row->total_tax;
        $this->total_final_expense = $row->total_final_expense;
        $this->url_complete = $row->url_complete;
        $this->lease_period = $row->lease_period;
        $this->percent = $row->percent;
        $this->fee_onetime = $row->fee_onetime;
        $this->internet = $row->internet;
        $this->iva = $row->iva;

        $this->guarantee_deposit_fee = $row->guarantee_deposit_fee;
        $this->no_pets = $row->no_pets;
        $this->elevators = $row->elevators;
        $this->integral_kitchen = $row->integral_kitchen;
        $this->security = $row->security;
        $this->playground_area = $row->playground_area;
        $this->gym = $row->gym;
        $this->party_room = $row->party_room;
        $this->multi_purpose_room = $row->multi_purpose_room;
        $this->swimming_pool = $row->swimming_pool;
        $this->rental_price_vat_included = $row->rental_price_vat_included;
        $this->guarantee_deposit_vat_included = $row->guarantee_deposit_vat_included;
        $this->guarantee_deposit_proprietary_vat_included = $row->guarantee_deposit_proprietary_vat_included;
        $this->legal_policy_vat_included = $row->legal_policy_vat_included;
        $this->will_renew = $row->will_renew;
        $this->use_custom_folio = $row->use_custom_folio;
        $this->custom_folio = $row->custom_folio;
        $this->guarantee_deposit_percent = $row->guarantee_deposit_percent;
        $this->total_guarantee_deposit = $row->total_guarantee_deposit;
        $this->total_guarantee_deposit_proprietary = $row->total_guarantee_deposit_proprietary;
        $this->guarantee_deposit_proprietary_fee = $row->guarantee_deposit_proprietary_fee;
        $this->companies_id = $row->companies_id;
        $this->surplus = $row->surplus;
        $this->template = $row->template;
        $this->note = $row->note;
        $this->company = $row->company;
        $this->contract_no = $row->contract_no;
        $this->payment_lease_agreement_month_one = $row->payment_lease_agreement_month_one;
        $this->payment_lease_agreement_each_month = $row->payment_lease_agreement_each_month;
        $this->payment_comments = $row->payment_comments;
        $this->signed_with_owner = $row->signed_with_owner;
        $this->company_no = $row->company_no;
        $this->annex = $row->annex;
        $this->mi_x = $row->mi_x;
        $this->folder_name = $row->folder_name;
        $this->any_files = $row->any_files;
        $this->post_image = $row->post_image;
        $this->folder_path = $row->folder_path;

        $products = [];
        foreach ($row->contractServiceProduct as $value)
            $products[] = new ContractServiceProductDto($value);

        $this->products = $products;
        $this->extra_expense = 0.00;

        foreach ($row->expenses()->get() as $value)
            $this->extra_expense += $value->amount_money;

        $this->extra_expense = round($this->extra_expense, 2); // Redondea a 2 decimales
    }
}
