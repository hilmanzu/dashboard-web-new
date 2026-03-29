<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLNGNominationRequest extends FormRequest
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
            'nomination_date' => 'required|date_format:Y-m-d',
            'received_date' => 'nullable',
            'effective_date_start' => 'nullable',
            'distribution_date' => 'nullable',
            'ghv' => 'nullable|numeric',
            'conversion_unit' => 'nullable|numeric',
            'days' => 'array',
            'days.*.operation_day' => 'required|numeric',
            'days.*.details' => 'array',
            'days.*.details.*.start_time' => 'required|date_format:H:i',
            'days.*.details.*.end_time' => 'required|date_format:H:i',
        ];
    }
}
