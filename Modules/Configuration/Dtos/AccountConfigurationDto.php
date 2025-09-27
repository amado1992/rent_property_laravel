<?php

namespace Modules\Configuration\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Configuration\Models\AccountConfiguration;

/**
 * Class AccountConfigurationDto
 * @package Modules\Configuration\Dtos
 *
 * @OA\Schema (
 *      schema="AccountConfigurationDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="bank_name",
 *          description="bank_name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="bank_rfc",
 *          description="bank_rfc",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number_account",
 *          description="number_account",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="active",
 *          description="active",
 *          type="boolean"
 *      ),
 *      @OA\Property (
 *          property="deleted",
 *          description="deleted",
 *          type="boolean"
 *      )
 * )
 */
class AccountConfigurationDto
{
    use JsonSerializeTrait;

    public $id;
    public $bank_name;
    public $bank_rfc;
    public $number_account;
    public $active;
    public $deleted;

    public function __construct(AccountConfiguration $accountConfiguration)
    {
        $this->id = $accountConfiguration->id;
        $this->bank_name = $accountConfiguration->bank_name;
        $this->bank_rfc = $accountConfiguration->bank_rfc;
        $this->number_account = $accountConfiguration->number_account;
        $this->active = $accountConfiguration->active;
        $this->deleted = $accountConfiguration->isAccountCanBeDeleted;
    }
}
