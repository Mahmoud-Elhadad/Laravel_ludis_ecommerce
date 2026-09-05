<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EcommUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "user_name" => "required|string|min:3" ,
            "user_email" => "required|email|unique:ecomm_users,user_email" ,
            "user_password" => "required|string|min:6|same:confirm"  ,
            "user_gender" => "required|in:male,female" ,
           'user_phone' => "required|regex:/^01[0125][0-9]{8}$/|unique:ecomm_users,user_phone",
           'user_age' => "required|integer|between:18,75"
        ];
    }
}
