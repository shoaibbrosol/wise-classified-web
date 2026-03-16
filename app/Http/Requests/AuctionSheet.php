<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuctionSheet extends FormRequest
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
    public function rules(): array
    {
        return [
            "name" => 'required',
            "email" => 'required',
            "number" => 'required',
            "payment_method" => 'required_without:quota_id',
            "chassis" => 'required',
            'first_image' => 'image|mimes:jpeg,png,gif,webp|max:2048',
            'second_image' => 'image|mimes:jpeg,png,gif,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'number.required' => 'Phone number is required. Please follow this format: 0300_______.',
            'chassis.required' => 'Chassis number is required.',
            'first_image.image' => 'The first image must be a valid image file.',
            'first_image.mimes' => 'The first image must be in jpeg, png, gif, or webp format.',
            'first_image.max' => 'The first image may not be greater than 2MB.',
            'second_image.image' => 'The second image must be a valid image file.',
            'second_image.mimes' => 'The second image must be in jpeg, png, gif, or webp format.',
            'second_image.max' => 'The second image may not be greater than 2MB.',
        ];
    }

}
