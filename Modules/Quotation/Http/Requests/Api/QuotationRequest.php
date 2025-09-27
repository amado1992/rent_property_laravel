<?php

namespace Modules\Quotation\Http\Requests\Api;

use Modules\Quotation\Models\Quotation;
use InfyOm\Generator\Request\APIRequest;

class QuotationRequest extends APIRequest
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
        return Quotation::rules($this->id);
    }
}
