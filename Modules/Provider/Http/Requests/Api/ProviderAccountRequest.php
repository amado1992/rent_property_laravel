<?php

namespace Modules\Provider\Http\Requests\Api;

use Modules\Provider\Models\ProviderAccount;
use InfyOm\Generator\Request\APIRequest;

class ProviderAccountRequest extends APIRequest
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
        return ProviderAccount::rules($this->id);
    }
}
