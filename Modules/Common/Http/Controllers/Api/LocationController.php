<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\LocationRepository;

/**
 * Class LocationController
 * @package Modules\Common\Http\Controllers\Api
 */
class LocationController extends CommonController
{
    /**
     * @var LocationRepository
     */
    private $locationRepository;

    public function __construct(LocationRepository $locationRepo)
    {
        $this->locationRepository = $locationRepo;
    }
}
