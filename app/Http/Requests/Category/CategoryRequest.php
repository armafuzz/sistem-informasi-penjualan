<?php

    namespace App\Http\Requests\Category;
    use Illuminate\Validation\Rule;

    use Illuminate\Foundation\Http\FormRequest;

    class CategoryRequest extends FormRequest
    {
        public function authorize(): bool
        {
            return true;
        }

        public function rules(): array
        {
            return [
                'name' => ['required','string','max:100',
                    Rule::unique('categories', 'name')
                        // ->ignore($this->route('category')),
                ],
            ];
        }
    }