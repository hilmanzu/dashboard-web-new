<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AccountInfoRequest extends FormRequest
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
            'first_name' => 'required',
            'last_name' => 'required',
            'phone_number' => 'nullable|between:8,15',
            'address' => 'nullable',
            'picture_profile' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
            'signature' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
        ];
    }

    public function failedValidation(Validator $validator) { 
         //write your bussiness logic here otherwise it will give same old JSON response
        // throw new HttpResponseException(response()->json($validator->errors(), 422)); 
        return redirect()->back('account.index', ['errors' => $validator->errors()]);
    }
}
