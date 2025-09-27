<?php

namespace Modules\Inventory\Dtos;

use Modules\Common\Dtos\JsonSerializeTrait;
use Modules\Inventory\Models\MotiveMovement;

/**
 * Class MotiveMovementDto
 * @package Modules\Inventory\Dtos
 *
 * @OA\Schema (
 *      schema="MotiveMovementDto",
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
 *          property="name",
 *          description="name",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="operation",
 *          description="operation",
 *          type="string"
 *      ),
 *      @OA\Property (
 *          property="system",
 *          description="system",
 *          type="boolean"
 *      ),
 *      @OA\Property (
 *          property="description",
 *          description="description",
 *          type="string"
 *      )
 * )
 */
class MotiveMovementDto
{
    use JsonSerializeTrait;

    public $id;
    public $number;
    public $name;
    public $operation;
    public $system;
    public $description;

    public function __construct(MotiveMovement $motiveMovement)
    {
        $this->id = $motiveMovement->id;
        $this->number = $motiveMovement->number;
        $this->name = $motiveMovement->name;
        $this->operation = $motiveMovement->operation;
        $this->system = $motiveMovement->system;
        $this->description = $motiveMovement->description;
    }
}
