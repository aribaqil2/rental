<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CarUpdateRequest extends FormRequest
{
    /**
     * Route admin sudah dijaga middleware auth + is_admin,
     * pemeriksaan ini lapisan kedua agar request ini tidak dipakai di luar admin.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nama_mobil' => ['required', 'string', 'max:255'],
            'harga_sewa' => ['required', 'integer', 'min:0'],
            'gambar' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bahan_bakar' => ['required', 'string', 'max:100'],
            'jumlah_kursi' => ['required', 'integer', 'min:1', 'max:60'],
            'transmisi' => ['required', 'in:manual,otomatis'],
            'status' => ['required', 'in:tersedia,tidak tersedia'],
            'deskripsi' => ['required', 'string'],
            'p3k' => ['required', 'boolean'],
            'charger' => ['required', 'boolean'],
            'audio' => ['required', 'boolean'],
            'ac' => ['required', 'boolean'],
        ];
    }
}
