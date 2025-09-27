<?php

namespace Modules\Purchase\Http\Requests\Api;

use Modules\Purchase\Models\Purchase;
use InfyOm\Generator\Request\APIRequest;

class PurchaseRequest extends APIRequest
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
        return Purchase::rules($this->id);
    }
}
