<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class jazzCashRequest extends FormRequest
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
            'amount' => 'required',
            'chassis' => 'required',
            'auction_id' => 'required',
            'name' => 'required|string',
            'email' => 'required|email',
            'payment_method' => 'required',
            'phone_number' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'Amount is required.',
            'chassis.required' => 'Chassis number is required.',
            'auction_id.required' => 'Auction ID is required.',
            'name.required' => 'Name is required.',
            'name.string'   => 'Name must be a string.',
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'phone_number.required' => 'Phone number is required.',
            'payment_method.required' => 'Payment method is required.',
        ];
    }

}
