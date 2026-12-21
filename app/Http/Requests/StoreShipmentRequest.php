<?php

namespace App\Http\Requests;

class StoreShipmentRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'destination' => ['required', 'string', 'max:255'],
            'qty' => ['required', 'integer', 'min:1'],
            'promo_bonus_qty' => ['nullable', 'integer', 'min:0'],
            'shipment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
