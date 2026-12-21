<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckPesananRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'no_telepon' => preg_replace('/\D+/', '', (string) $this->input('no_telepon')),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_booking' => ['required', 'string', 'max:30'],
            'no_telepon' => ['required', 'regex:/^\d{8,15}$/'],
        ];
    }
}
