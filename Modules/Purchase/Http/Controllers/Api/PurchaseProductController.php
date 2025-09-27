<?php

namespace Modules\Purchase\Http\Controllers\Api;

use Modules\Purchase\Repositories\PurchaseProductRepository;
use Modules\Common\Http\Controllers\Api\CommonController;

/**
 * Class PurchaseProductController
 * @package Modules\Purchase\Http\Controllers\Api
 */
class PurchaseProductController extends CommonController
{
    /**
     * @var PurchaseProductRepository
     */
    private $purchaseProductRepository;

    public function __construct(PurchaseProductRepository $purchaseProductRepo)
    {
        $this->purchaseProductRepository = $purchaseProductRepo;
    }
}
