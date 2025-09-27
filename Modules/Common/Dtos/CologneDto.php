<?php

namespace Modules\Common\Dtos;

use Modules\Common\Models\Cologne;

/**
 * Class CologneDto
 * @package Modules\Common\Dtos
 *
 * @OA\Schema (
 *      schema="CologneDto",
 *      required={},
 *      @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *      ),
 *      @OA\Property (
 *          property="code",
 *          description="code",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="postal_code",
 *          description="postal_code",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *      )
 * )
 */
class CologneDto
{
    use JsonSerializeTrait;

    public $id;
    public $code;
    public $postal_code;
    public $name;

    public function __construct(Cologne $cologne)
    {
        $this->id = $cologne->id;
        $this->code = $cologne->code;
        $this->postal_code = $cologne->postal_code;
        $this->name = $cologne->name;
    }
}
