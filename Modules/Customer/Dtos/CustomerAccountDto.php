<?php

namespace Modules\Customer\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Customer\Models\CustomerAccount;

/**
 * Class CustomerAccountDto
 * @package Modules\Customer\Dtos
 *
 * @OA\Schema (
 *      schema="CustomerAccountDto",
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
class CustomerAccountDto
{
    use JsonSerializeTrait;

    public $id;
    public $bank_name;
    public $bank_rfc;
    public $number_account;
    public $active;
    public $deleted;

    public function __construct(CustomerAccount $customerAccount)
    {
        $this->id = $customerAccount->id;
        $this->bank_name = $customerAccount->bank_name;
        $this->bank_rfc = $customerAccount->bank_rfc;
        $this->number_account = $customerAccount->number_account;
        $this->active = $customerAccount->active;
        $this->deleted = $customerAccount->isAccountCanBeDeleted;
    }
}
