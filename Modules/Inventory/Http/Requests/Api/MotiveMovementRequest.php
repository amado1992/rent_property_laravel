<?php

namespace Modules\Inventory\Http\Requests\Api;

use InfyOm\Generator\Request\APIRequest;
use Modules\Inventory\Models\MotiveMovement;

class MotiveMovementRequest extends APIRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return MotiveMovement::rules($this->id);
    }
}
