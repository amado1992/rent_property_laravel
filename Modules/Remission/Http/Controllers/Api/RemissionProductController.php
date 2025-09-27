<?php

namespace Modules\Remission\Http\Controllers\Api;

use Modules\Remission\Repositories\RemissionProductRepository;
use Modules\Common\Http\Controllers\Api\CommonController;

/**
 * Class RemissionProductController
 * @package Modules\Remission\Http\Controllers\Api
 */
class RemissionProductController extends CommonController
{
    /**
     * @var RemissionProductRepository
     */
    private $remissionProductRepository;

    public function __construct(RemissionProductRepository $remissionProductRepo)
    {
        $this->remissionProductRepository = $remissionProductRepo;
    }
}
