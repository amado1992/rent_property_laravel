<?php

namespace Modules\User\Http\Requests\Api;

use InfyOm\Generator\Request\APIRequest;

class RoleRequest extends APIRequest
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
        if (!$this->id) {
            return [
                'name' => 'required|unique:roles,name',
                'permissions.*.permission' => 'required|exists:permissions,name'
            ];
        } else {
            return [
                'name' => 'required|unique:roles,name,' . $this->id,
                'permissions.*.permission' => 'required|exists:permissions,name'
            ];
        }
    }
}
