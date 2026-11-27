<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchAppointmentPatientsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'staff']) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['search' => ['required', 'string', 'min:2', 'max:255']];
    }
}
