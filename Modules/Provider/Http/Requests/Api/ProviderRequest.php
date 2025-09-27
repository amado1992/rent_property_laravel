<?php

namespace Modules\Provider\Http\Requests\Api;

use Modules\Provider\Models\Provider;
use InfyOm\Generator\Request\APIRequest;

class ProviderRequest extends APIRequest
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
        return Provider::rules($this->id, $this->rfc);
    }
}
