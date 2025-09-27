<?php

namespace Modules\Remission\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Quotation\Dtos\QuotationDto;
use Modules\Remission\Models\Remission;

/**
 * Class RemissionDto
 * @package Modules\Remission\Dtos
 *
 * @OA\Schema (
 *      schema="RemissionDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="number",
 *          description="number",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="date",
 *          description="date",
 *          type="string",
 *          format="date-time"
 *      ),
 *      @OA\Property (
 *          property="address",
 *          description="address",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="location",
 *          description="location",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="receives",
 *          description="receives",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="observations",
 *          description="observations",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="quotation",
 *          description="quotation",
 *          ref="#/components/schemas/QuotationDto"
 *      ),
 *      @OA\Property (
 *          property="products",
 *          description="products",
 *          type="array",
 *          @OA\Items (ref ="#/components/schemas/RemissionProductDto")
 *      )
 * )
 */
class RemissionDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $date;
    public $address;
    public $location;
    public $receives;
    public $observations;
    public $quotation;
    public $products;

    public function __construct(Remission $remission)
    {
        $this->id = $remission->id;
        $this->number = $remission->number;
        $this->date = $remission->date;
        $this->address = $remission->address;
        $this->location = $remission->location;
        $this->receives = $remission->receives;
        $this->observations = $remission->observations;
        $this->quotation = $remission->quotation ? new QuotationDto($remission->quotation) : null;

        $products = [];
        foreach ($remission->products as $product) {
            $products[] = new RemissionProductDto($product);
        }
        $this->products = $products;
    }
}
