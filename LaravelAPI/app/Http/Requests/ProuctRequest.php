<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProuctRequest extends FormRequest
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
            'name'=>'required|string',
            'price'=>'required|numeric|min:1',
            'stock'=>'required|numeric|min:1',
            'category_id'=>'required|exists:categories,id',
            'thum_img'=>'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'product_images'=>'required|array',
            'product_images.*'=>'image|mimes:png,jpg,jpeg,webp|max:2048',
        ];
    }
}
