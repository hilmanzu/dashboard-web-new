<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FindLNGSupplyProjectionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'q' => 'nullable',
            'status' => 'nullable',
            'page' => 'nullable|numeric',
            'limit' => 'nullable|numeric',
            'sort_by' => 'nullable',
            'sort_order' => 'nullable',
        ];
    }
}
