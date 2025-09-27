<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KegiatanRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'judul'     => ['required','string','min:3','max:150'],
            'tanggal'   => ['nullable','date'], // boleh kosong; kalau wajib, ganti 'required|date'
            'lokasi'    => ['nullable','string','max:150'],
            'deskripsi' => ['nullable','string','max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.min'      => 'Judul minimal 3 karakter.',
            'judul.max'      => 'Judul maksimal 150 karakter.',
            'tanggal.date'   => 'Format tanggal tidak valid.',
            'lokasi.max'     => 'Lokasi maksimal 150 karakter.',
            'deskripsi.max'  => 'Deskripsi maksimal 1000 karakter.',
        ];
    }
}