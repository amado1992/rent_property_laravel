<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\UnitMeasurementRepository;

/**
 * Class UnitMeasurementController
 * @package Modules\Common\Http\Controllers\Api
 */
class UnitMeasurementController extends CommonController
{
    /**
     * @var UnitMeasurementRepository
     */
    private $unitMeasurementRepository;

    public function __construct(UnitMeasurementRepository $unitMeasurementRepo)
    {
        $this->unitMeasurementRepository = $unitMeasurementRepo;
    }
}
