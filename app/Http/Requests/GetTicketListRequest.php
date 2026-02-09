<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetTicketListRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'filters.search' => ['nullable', 'string', 'max:255'],
            'filters.status' => ['nullable', 'integer', Rule::in(TicketStatus::TICKET_STATUS_LIST)],
            'filters.start_date' => ['nullable', 'date'],
            'filters.end_date' => ['nullable', 'date'],

            'page' => ['nullable', 'int', 'min:0'],
            'per_page' => ['nullable', 'int'],
        ];
    }
}
