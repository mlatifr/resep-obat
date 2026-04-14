<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'examination_id' => 'required|exists:examinations,id',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|string',
            'items.*.medicine_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.instructions' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'examination_id.required' => 'Pemeriksaan harus dipilih.',
            'examination_id.exists' => 'Pemeriksaan tidak ditemukan.',
            'items.required' => 'Minimal harus ada satu obat yang diresepkan.',
            'items.*.medicine_id.required' => 'ID obat harus diisi untuk setiap item.',
            'items.*.medicine_name.required' => 'Nama obat harus diisi untuk setiap item.',
            'items.*.quantity.required' => 'Jumlah obat harus diisi untuk setiap item.',
            'items.*.quantity.min' => 'Jumlah obat minimal 1.',
        ];
    }
}
