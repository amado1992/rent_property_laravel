<?php

namespace Modules\Inventory\Http\Controllers\Api;

use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Inventory\Repositories\MotiveMovementRepository;

/**
 * Class MotiveMovementController
 * @package Modules\Inventory\Http\Controllers\Api
 */
class MotiveMovementController extends CommonController
{
    /**
     * @var MotiveMovementRepository
     */
    private $motiveMovementRepository;

    public function __construct(MotiveMovementRepository $motiveMovementRepo)
    {
        $this->motiveMovementRepository = $motiveMovementRepo;
    }
}
