<?php

namespace Modules\Customer\Http\Controllers\Api;

use Modules\Customer\Repositories\CustomerContactRepository;
use Modules\Common\Http\Controllers\Api\CommonController;

/**
 * Class CustomerContactController
 * @package Modules\Customer\Http\Controllers\Api
 */
class CustomerContactController extends CommonController
{
    /**
     * @var CustomerContactRepository
     */
    private $customerContactRepository;

    public function __construct(CustomerContactRepository $customerContactRepo)
    {
        $this->customerContactRepository = $customerContactRepo;
    }
}
