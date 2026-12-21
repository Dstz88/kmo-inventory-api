<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateBookRequest extends StoreBookRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $book = $this->route('book');

        $rules['code'] = [
            'required',
            'string',
            'max:30',
            Rule::unique('books', 'code')->ignore($book),
        ];

        $rules['isbn'] = [
            'nullable',
            'string',
            'max:30',
            Rule::unique('books', 'isbn')->ignore($book),
        ];

        return $rules;
    }
}
