<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FindLNGNominationRequest extends FormRequest
{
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

    public function prepareForValidation()
    {
        $this->merge([
            'sort_by' => $this->sort_by ?: 'created_at',
            'sort_order' => $this->sort_order ?: 'desc',
        ]);
    }

}
