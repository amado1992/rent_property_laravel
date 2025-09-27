<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\FiscalRegimen;

/**
 * Class FiscalRegimenDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="FiscalRegimenDto",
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
class FiscalRegimenDto
{
    use JsonSerializeTrait;

    public $id;
    public $key_sat;
    public $description;

    public function __construct(FiscalRegimen $fiscalRegimen)
    {
        $this->id = $fiscalRegimen->id;
        $this->key_sat = $fiscalRegimen->key_sat;
        $this->description = $fiscalRegimen->description;
    }
}
