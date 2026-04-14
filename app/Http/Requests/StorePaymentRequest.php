<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prescription_id' => 'required|exists:prescriptions,id',
            'payment_method' => 'required|in:cash,card,transfer',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'prescription_id.required' => 'Resep harus dipilih.',
            'prescription_id.exists' => 'Resep tidak ditemukan.',
            'payment_method.required' => 'Metode pembayaran harus dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ];
    }
}
