<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateBookReturnStatusRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'replacement_status' => ['required', Rule::in(['open', 'in_process', 'replaced', 'rejected'])],
        ];
    }
}
