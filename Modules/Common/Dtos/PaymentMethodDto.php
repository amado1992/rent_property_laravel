<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\PaymentMethod;

/**
 * Class PaymentMethodDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="PaymentMethodDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="key_sat",
 *          description="key_sat",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class PaymentMethodDto
{
    use JsonSerializeTrait;

    public $id;
    public $key;
    public $description;

    public function __construct(PaymentMethod $paymentMethod)
    {
        $this->id = $paymentMethod->id;
        $this->key_sat = $paymentMethod->key_sat;
        $this->description = $paymentMethod->description;
    }
}
