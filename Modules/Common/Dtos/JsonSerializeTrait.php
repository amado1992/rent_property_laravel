<?php

namespace Modules\Common\Dtos;

/**
 * Trait JsonSerializeTrait
 * @package Modules\Common\Dtos
 */
trait JsonSerializeTrait
{
    public function jsonSerialize()
    {
        $result = [];
        foreach ($this as $property => $value) {
            $result[$property] = $value;
        }

        return $result;
    }
}
