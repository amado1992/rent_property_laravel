<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\FiscalRegimenRepository;

/**
 * Class FiscalRegimenController
 * @package Modules\Common\Http\Controllers\Api
 */
class FiscalRegimenController extends CommonController
{
    /**
     * @var FiscalRegimenRepository
     */
    private $fiscalRegimenRepository;

    public function __construct(FiscalRegimenRepository $fiscalRegimenRepo)
    {
        $this->fiscalRegimenRepository = $fiscalRegimenRepo;
    }
}
