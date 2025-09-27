<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\UseCFDIRepository;

/**
 * Class UseCFDIController
 * @package Modules\Common\Http\Controllers\Api
 */
class UseCFDIController extends CommonController
{
    /**
     * @var UseCFDIRepository
     */
    private $useCFDIRepository;

    public function __construct(UseCFDIRepository $useCFDIRepo)
    {
        $this->useCFDIRepository = $useCFDIRepo;
    }
}
