<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservasiRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'no_telepon' => preg_replace('/\D+/', '', (string) $this->input('no_telepon')),
            'opsi_pembayaran' => $this->input('opsi_pembayaran', 'dp_50'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'no_telepon' => ['required', 'regex:/^\d{8,15}$/'],
            'id_camping' => ['required', 'integer', 'exists:camping,id_camping,status,Aktif'],
            'tanggal_checkin' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_checkout' => ['required', 'date', 'after:tanggal_checkin'],
            'jenis_tenda' => ['required', Rule::in(['sendiri', 'sewa'])],
            'opsi_pembayaran' => ['required', Rule::in(['dp_50', 'full'])],
            'jumlah_tenda_sewa' => ['required', 'integer', 'min:1'],
            'jumlah_pengunjung' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_checkout.after' => 'Tanggal check-out harus setelah tanggal check-in.',
            'no_telepon.regex' => 'Nomor WhatsApp harus berisi 8 sampai 15 digit.',
        ];
    }
}
