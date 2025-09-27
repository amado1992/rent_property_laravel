<?php


namespace Modules\Common\Dtos;

use Modules\Common\Models\Bill;

/**
 * Class BillDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="BillDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="name_bank",
 *          description="name_bank",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="clabe",
 *          description="clabe",
 *          type="string"
 *      )
 * )
 */
class BillDto
{
    public $id;
    public $name_bank;
    public $number;
    public $clabe;

    public function __construct(Bill $bill)
    {
        $this->id = $bill->id;
        $this->name_bank = $bill->name_bank;
        $this->number = $bill->number;
        $this->clabe = $bill->clabe;
    }
}
