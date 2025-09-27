<?php

namespace Modules\Quotation\Http\Controllers\Api;

use Modules\Quotation\Repositories\QuotationProductRepository;
use Modules\Common\Http\Controllers\Api\CommonController;

/**
 * Class QuotationProductController
 * @package Modules\Quotation\Http\Controllers\Api
 */
class QuotationProductController extends CommonController
{
    /**
     * @var QuotationProductRepository
     */
    private $quotationProductRepository;

    public function __construct(QuotationProductRepository $quotationProductRepo)
    {
        $this->quotationProductRepository = $quotationProductRepo;
    }
}
