<?php

namespace App\Http\Requests\ProductMainImage;

use Illuminate\Foundation\Http\FormRequest;

class ProductMainImageUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => ['required','image','mimes:jpg,jpeg,png,webp','max:2048',],
        ];
    }
}