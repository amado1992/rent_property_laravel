<?php

namespace Modules\Customer\Http\Requests\Api;

use Modules\Customer\Models\Customer;
use InfyOm\Generator\Request\APIRequest;

class CustomerRequest extends APIRequest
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
        return Customer::rules($this->id, $this->rfc);
    }
}
