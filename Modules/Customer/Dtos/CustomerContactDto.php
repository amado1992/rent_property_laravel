<?php

namespace Modules\Customer\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Customer\Models\CustomerContact;

/**
 * Class CustomerContactDto
 * @package Modules\Customer\Dtos
 *
 * @OA\Schema (
 *      schema="CustomerContactDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="email",
 *          description="email",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="phone",
 *          description="phone",
 *          type="string"
 *      )
 * )
 */
class CustomerContactDto
{
    use JsonSerializeTrait;

    public $id;
    public $name;
    public $email;
    public $phone;

    public function __construct(CustomerContact $customerContact)
    {
        $this->id = $customerContact->id;
        $this->name = $customerContact->name;
        $this->email = $customerContact->email;
        $this->phone = $customerContact->phone;
    }
}
