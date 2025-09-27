<?php

namespace Modules\CompanyAnnex\Dtos;

class PaymentCompanyDto
{
    public $annex;
    public $property;
    public $startRenta;
    public $endRenta;
    public $company_status_renta;
    public $month;
    public function __construct($annex, $property, $startRenta, $endRenta, $company_status_renta, $month)
    {
        $this->annex = $annex;
        $this->property = $property;
        $this->startRenta = $startRenta;
        $this->endRenta = $endRenta;
        $this->company_status_renta = $company_status_renta;
        $this->month = $month;
    }

}
