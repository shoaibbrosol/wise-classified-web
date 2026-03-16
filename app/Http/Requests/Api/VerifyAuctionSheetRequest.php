<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class VerifyAuctionSheetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'chassis_number' => [
                'required',
                //'regex:/^[A-Z0-9&]{2,10}-[A-Z0-9x]{5,10}$/i'
                'regex:/^([A-Z0-9&]{2,10}-[A-Z0-9x]{5,10}|TEST)$/i'
            ],
        ];
    }

    public function messages()
    {
        return [
            'chassis_number.required' =>"Chassis number is required.",
            'chassis_number.regex' => "Invalid chassis number format'.",
        ];
    }


}
