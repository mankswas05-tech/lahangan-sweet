<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKontenBerandaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        $content = $this->route('content');
        $isGalleryPhoto = $content instanceof \App\Models\KontenBeranda
            && str_starts_with($content->section_key, 'gallery.photo.');

        return [
            'judul' => ['required', 'string', 'max:150'],
            'isi_konten' => [$isGalleryPhoto ? 'nullable' : 'required', 'string', 'max:10000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hapus_gambar' => ['nullable', 'boolean'],
            'status_tampil' => ['required', Rule::in(['Tampil', 'Disembunyikan'])],
        ];
    }
}
