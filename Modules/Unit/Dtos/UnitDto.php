<?php

namespace Modules\Unit\Dtos;

use Modules\Unit\Models\Unit;

/**
 * Unit dto
 */
class UnitDto
{
    public $id;
    public $name;
    public $address;
    public $description;
    public $area;
    public $typeUnit;
    public $property;
    public $types_units_id;
    public $properties_id;

    public function __construct(Unit $row)
    {
        $this->id = $row->id;
        $this->name = $row->name ?? "";
        $this->address = $row->address ?? "";
        $this->description = $row->description ?? "";
        $this->area = $row->area ?? "";
        $this->types_units_id = $row->types_units_id;
        $this->properties_id = $row->properties_id;

        $this->property = $row->property;
        $this->typeUnit = $row->typeUnit;
    }
}
