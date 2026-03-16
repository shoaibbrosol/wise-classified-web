<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class directBankTransferRequest extends FormRequest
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
            'transaction_number' => 'required',
            'amount' => 'required',
            'chassis' => 'required',
            'auction_id' => 'required',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'required',
            'images' => 'nullable|array|max:2',
            'images.*' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'transaction_number.required' => 'Transaction number is required.',
            'amount.required' => 'Amount is required.',
            'chassis.required' => 'Chassis number is required.',
            'auction_id.required' => 'Auction ID is required.',
            'name.required' => 'Name is required.',
            'name.string'   => 'Name must be a string.',
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'phone_number.required' => 'Phone number is required.',
            'images.array' => 'Images must be sent as an array.',
            'images.max'   => 'You can upload a maximum of 2 images.',
            'images.*.string' => 'Each image must be a valid base64-encoded string.',
        ];
    }

}
