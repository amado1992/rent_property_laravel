<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\Catalogue;

/**
 * Class CatalogueDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="CatalogueDto",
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
 *      ),
 *      @OA\Property (
 *          property="is_dangerous_material",
 *          description="is_dangerous_material",
 *          type="string"
 *      )
 * )
 */
class CatalogueDto
{
    use JsonSerializeTrait;

    public $id;
    public $key_sat;
    public $description;
    public $is_dangerous_material;

    public function __construct(Catalogue $catalogue)
    {
        $this->id = $catalogue->id;
        $this->key_sat = $catalogue->key_sat;
        $this->description = $catalogue->description;
        $this->is_dangerous_material = $catalogue->is_dangerous_material;
    }
}
