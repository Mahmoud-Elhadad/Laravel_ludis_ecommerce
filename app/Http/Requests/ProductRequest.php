<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            "product_name" => "required|string|min:3" ,
            "price" => "required|numeric|min:1" ,
            "sale" => "required|numeric|min:0" ,
            "count" => "required|integer|min:1" ,
            "image" => "required|array" ,
            "image.*" => "image" ,
            "cat_id" => "required|exists:categories,id"
        ];
    }
}
