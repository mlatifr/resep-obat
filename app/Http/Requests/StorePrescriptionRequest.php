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
        \Log::info('StorePrescriptionRequest validation', [
            'all_data' => $this->all(),
        ]);

        return [
            'examination_id' => 'required|exists:examinations,id',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|string',
            'items.*.medicine_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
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
            'items.*.unit_price.required' => 'Harga satuan harus diisi untuk setiap item.',
            'items.*.unit_price.numeric' => 'Harga satuan harus berupa angka.',
            'items.*.unit_price.min' => 'Harga satuan tidak boleh negatif.',
            'items.*.total_price.required' => 'Harga total harus diisi untuk setiap item.',
            'items.*.total_price.numeric' => 'Harga total harus berupa angka.',
            'items.*.total_price.min' => 'Harga total tidak boleh negatif.',
        ];
    }
}
