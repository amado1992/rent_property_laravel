<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\UnitMeasurement;

/**
 * Class UnitMeasurementDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="UnitMeasurementDto",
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
class UnitMeasurementDto
{
    use JsonSerializeTrait;

    public $id;
    public $key_sat;
    public $description;

    public function __construct(UnitMeasurement $unitMeasurement)
    {
        $this->id = $unitMeasurement->id;
        $this->key_sat = $unitMeasurement->key_sat;
        $this->description = $unitMeasurement->description;
    }
}
