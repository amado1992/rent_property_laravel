<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\CountryRepository;

/**
 * Class CountryController
 * @package Modules\Common\Http\Controllers\Api
 */
class CountryController extends CommonController
{
    /**
     * @var CountryRepository
     */
    private $countryRepository;

    public function __construct(CountryRepository $countryRepo)
    {
        $this->countryRepository = $countryRepo;
    }
}
