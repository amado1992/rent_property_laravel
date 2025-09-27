<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\PaymentMethodRepository;

/**
 * Class PaymentMethodController
 * @package Modules\Common\Http\Controllers\Api
 */
class PaymentMethodController extends CommonController
{
    /**
     * @var PaymentMethodRepository
     */
    private $paymentMethodRepository;

    public function __construct(PaymentMethodRepository $paymentMethodRepo)
    {
        $this->paymentMethodRepository = $paymentMethodRepo;
    }
}
