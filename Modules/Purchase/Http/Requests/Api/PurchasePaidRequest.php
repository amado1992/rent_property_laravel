<?php

namespace Modules\Purchase\Http\Requests\Api;

use InfyOm\Generator\Request\APIRequest;

class PurchasePaidRequest extends APIRequest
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
        return [
            'bill_id' => 'required|exists:bills,id',
            'total_paid' => 'required'
        ];
    }
}
