<?php

namespace Modules\Purchase\Http\Requests\Api;

use Modules\Purchase\Models\Reception;
use InfyOm\Generator\Request\APIRequest;

class ReceptionRequest extends APIRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return Reception::rules($this->id);
    }
}
