<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreBookReturnRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'issue_type' => ['required', Rule::in(['print_defect', 'courier_damage', 'other'])],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
