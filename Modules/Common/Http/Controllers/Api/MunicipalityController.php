<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\MunicipalityRepository;

/**
 * Class MunicipalityController
 * @package Modules\Common\Http\Controllers\Api
 */
class MunicipalityController extends CommonController
{
    /**
     * @var MunicipalityRepository
     */
    private $municipalityRepository;

    public function __construct(MunicipalityRepository $municipalityRepo)
    {
        $this->municipalityRepository = $municipalityRepo;
    }
}
