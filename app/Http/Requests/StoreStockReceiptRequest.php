<?php

namespace App\Http\Requests;

class StoreStockReceiptRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'delivery_note_number' => ['required', 'string', 'max:50'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'source' => ['required', 'string', 'max:255'],
            'received_date' => ['required', 'date'],
            'expected_qty' => ['required', 'integer', 'min:1'],
            'physical_qty' => ['required', 'integer', 'min:0'],
            'promo_bonus_qty' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
