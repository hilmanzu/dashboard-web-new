<?php

namespace App\Http\Requests;

use App\Models\LNGNomination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLNGNominationRequest extends FormRequest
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
            'days' => 'array',
            'days.*.operation_day' => 'required|numeric',
            'days.*.details' => 'array',
            'days.*.details.*.start_time' => 'required|date_format:H:i',
            'days.*.details.*.end_time' => 'required|date_format:H:i',
            'status' => ['required', Rule::in(LNGNomination::LNG_NOMINATION_STATUS_NOMINATED,
                LNGNomination::LNG_NOMINATION_STATUS_ON_PROGRESS,
                LNGNomination::LNG_NOMINATION_STATUS_REVISION,
                LNGNomination::LNG_NOMINATION_STATUS_INFO)]
        ];
    }
}

