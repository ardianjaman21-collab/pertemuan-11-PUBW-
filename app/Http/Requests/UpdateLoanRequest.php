<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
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
        'tanggal_pinjam'  => ['sometimes', 'required', 'date_format:Y-m-d'],
        'tanggal_kembali' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        'status'          => ['sometimes', 'required', 'in:Dipinjam,Dikembalikan'],
    ];
}

}
