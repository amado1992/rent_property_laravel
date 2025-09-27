<?php

namespace Modules\Common\Http\Controllers\Api;

use Modules\Common\Repositories\StoreFileRepository;

/**
 * Class StoreFileController
 * @package Modules\Common\Http\Controllers\Api
 */
class StoreFileController extends CommonController
{
    /**
     * @var StoreFileRepository
     */
    private $storeFileRepository;

    public function __construct(StoreFileRepository $storeFileRepo)
    {
        $this->storeFileRepository = $storeFileRepo;
    }
}
