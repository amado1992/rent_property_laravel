<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\PaymentFormatRepository;

/**
 * Class PaymentFormatController
 * @package Modules\Common\Http\Controllers\Api
 */
class PaymentFormatController extends CommonController
{
    /**
     * @var PaymentFormatRepository
     */
    private $paymentFormatRepository;

    public function __construct(PaymentFormatRepository $paymentFormatRepo)
    {
        $this->paymentFormatRepository = $paymentFormatRepo;
    }
}
