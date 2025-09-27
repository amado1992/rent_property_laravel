<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\PaymentFormat;

/**
 * Class PaymentFormatDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="PaymentFormatDto",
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
class PaymentFormatDto
{
    use JsonSerializeTrait;

    public $id;
    public $key_sat;
    public $description;

    public function __construct(PaymentFormat $paymentFormat)
    {
        $this->id = $paymentFormat->id;
        $this->key_sat = $paymentFormat->key_sat;
        $this->description = $paymentFormat->description;
    }
}
