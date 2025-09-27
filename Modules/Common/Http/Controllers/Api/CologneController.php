<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\CologneRepository;

/**
 * Class CologneController
 * @package Modules\Common\Http\Controllers\Api
 */
class CologneController extends CommonController
{
    /**
     * @var CologneRepository
     */
    private $cologneRepository;

    public function __construct(CologneRepository $cologneRepo)
    {
        $this->cologneRepository = $cologneRepo;
    }
}
