<?php

namespace Modules\CompanyAnnex\Dtos;

use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\Contract\Dtos\ContractDto;

/**
 * Dto
 */
class CompanyAnnexDto
{
    public $id;
    public $date_created;
    public $client_rental_price;
    public $company_rental_price;
    public $client_furniture_rental_price;
    public $company_furniture_rental_price;
    public $furniture_companies_id;
    public $utility;
    public $status_company_id;
    public $payment_comments;
    public $signed_seal;
    public $contracts_id;
    public $contract;
    public $company;
    public $statusCompany;
    public $client_internet_rental_price;
    public $internet_companies_id;
    public $person_contracting_internet;
    public $internet_service_account;
    public $internet_service_comments;

    public function __construct(CompanyAnnex $row)
    {
        $this->id = $row->id;
        $this->date_created = $row->date_created;
        $this->client_rental_price = $row->client_rental_price;
        $this->company_rental_price = $row->company_rental_price;
        $this->client_furniture_rental_price = $row->client_furniture_rental_price;
        $this->company_furniture_rental_price = $row->company_furniture_rental_price;
        $this->furniture_companies_id = $row->furniture_companies_id;
        $this->utility = $row->utility;
        $this->status_company_id = $row->status_company_id;
        $this->payment_comments = $row->payment_comments;
        $this->signed_seal = $row->signed_seal;
        $this->contracts_id = $row->contracts_id;
        $this->contract = !empty($row->contract) ? new ContractDto($row->contract) : null;
        $this->company = $row->company;
        $this->statusCompany = $row->statusCompany;

        $this->client_internet_rental_price = $row->client_internet_rental_price;
        $this->internet_companies_id = $row->internet_companies_id;
        $this->person_contracting_internet = $row->person_contracting_internet;
        $this->internet_service_account = $row->internet_service_account;
        $this->internet_service_comments = $row->internet_service_comments;
    }
}
