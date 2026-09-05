<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateRequest extends FormRequest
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
        $admin_id = $this->route("admin");
        return [
            "name" => "required|string|min:3" ,
            "email" => [
                "required" ,
                "email" ,
                Rule::unique("admins" , "email")->ignore($admin_id) ,
            ],
            "gender" => "required|in:male,female" ,
            "image" => "image" ,
           'phone' => [
                "required" ,
                "regex:/^01[0125][0-9]{8}$/" ,
                Rule::unique("admins" , "phone")->ignore($admin_id) ,
           ],
           'age' => "required|integer|between:18,75"
        ];
    }
}
