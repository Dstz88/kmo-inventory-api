<?php

namespace App\Http\Requests;

class UpdateTrackingRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'tracking_number' => ['required', 'string', 'max:100'],
            'check_title' => ['required', 'accepted'],
            'check_qty' => ['required', 'accepted'],
            'check_condition' => ['required', 'accepted'],
        ];
    }
}
