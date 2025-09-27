<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\StateCountryRepository;

/**
 * Class StateCountryController
 * @package Modules\Common\Http\Controllers\Api
 */
class StateCountryController extends CommonController
{
    /**
     * @var StateCountryRepository
     */
    private $stateCountryRepository;

    public function __construct(StateCountryRepository $stateCountryRepo)
    {
        $this->stateCountryRepository = $stateCountryRepo;
    }
}
