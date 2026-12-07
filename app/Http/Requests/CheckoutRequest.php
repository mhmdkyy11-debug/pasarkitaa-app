<?php

namespace App\Http\Requests;

use App\Enums\MetodePembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'penerima' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'metode' => ['required', Rule::enum(MetodePembayaran::class)],
            'beli' => ['nullable', 'string', 'max:150'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:99'],
        ];
    }
}
