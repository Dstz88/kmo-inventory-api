<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreBookRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => ['required', 'string', 'max:30', 'unique:books,code'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:30', 'unique:books,isbn'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'synopsis' => ['nullable', 'string'],
            'print_type' => ['required', Rule::in(['reguler', 'pod'])],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'min_stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
