<?php

namespace Modules\User\Http\Requests\Api;

use Modules\User\Models\User;
use InfyOm\Generator\Request\APIRequest;

class UserRequest extends APIRequest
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
        return User::rules($this->id);
    }
}
