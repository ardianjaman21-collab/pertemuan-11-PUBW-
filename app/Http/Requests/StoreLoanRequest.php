<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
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
        'book_id'         => ['required', 'integer', 'exists:books,id'],
        'tanggal_pinjam'  => ['required', 'date_format:Y-m-d'],
        'tanggal_kembali' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_pinjam'],
    ];
}

}
