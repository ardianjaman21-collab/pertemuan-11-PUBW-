<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'judul'        => ['sometimes', 'required', 'string', 'max:200'],
        'penulis'      => ['sometimes', 'required', 'string', 'max:150'],
        'penerbit'     => ['sometimes', 'required', 'string', 'max:150'],
        'tahun_terbit' => ['sometimes', 'required', 'integer', 'between:1900,2100'],
        'stok'         => ['sometimes', 'required', 'integer', 'min:0'],
        'cover'        => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
        'remove_cover' => ['sometimes', 'boolean'],
    ];
}

public function messages(): array
{
    return [
        'stok.integer'    => 'Stok harus berupa angka.',
        'cover.max'       => 'Ukuran sampul maksimal 2 MB.',
        'cover.mimes'     => 'Format sampul harus jpg, jpeg, atau png.',
        'cover.uploaded'  => 'Sampul gagal diunggah, periksa ukuran file.',
    ];
}

}
