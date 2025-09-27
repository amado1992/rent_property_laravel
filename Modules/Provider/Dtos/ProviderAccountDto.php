<?php

namespace Modules\Provider\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Provider\Models\ProviderAccount;

/**
 * Class ProviderAccountDto
 * @package Modules\Provider\Dtos
 *
 * @OA\Schema (
 *      schema="ProviderAccountDto",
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
class ProviderAccountDto
{
    use JsonSerializeTrait;

    public $id;
    public $bank_name;
    public $bank_rfc;
    public $number_account;
    public $active;
    public $deleted;

    public function __construct(ProviderAccount $providerAccount)
    {
        $this->id = $providerAccount->id;
        $this->bank_name = $providerAccount->bank_name;
        $this->bank_rfc = $providerAccount->bank_rfc;
        $this->number_account = $providerAccount->number_account;
        $this->active = $providerAccount->active;
        $this->deleted = $providerAccount->isAccountCanBeDeleted;
    }
}
