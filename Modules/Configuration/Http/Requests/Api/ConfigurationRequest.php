<?php

namespace Modules\Configuration\Http\Requests\Api;

use Modules\Configuration\Models\Configuration;
use InfyOm\Generator\Request\APIRequest;

class ConfigurationRequest extends APIRequest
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
        return Configuration::rules($this->id);
    }
}
