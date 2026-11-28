<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'        => ['sometimes', 'required', 'string', 'max:255'],
            'penulis'      => ['sometimes', 'required', 'string', 'max:255'],
            'penerbit'     => ['sometimes', 'required', 'string', 'max:255'],
            'tahun_terbit' => ['sometimes', 'required', 'integer', 'digits:4'],
            'stok'         => ['sometimes', 'required', 'integer', 'min:0'],
            'cover'        => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max'      => 'Ukuran sampul maksimal 2 MB.',
            'cover.mimes'    => 'Format sampul harus jpg, jpeg, atau png.',
            'cover.uploaded' => 'Sampul gagal diunggah, periksa ukuran file.',
        ];
    }
}