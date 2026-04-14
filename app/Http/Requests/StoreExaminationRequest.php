<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExaminationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'examination_date' => 'required|date_format:Y-m-d\TH:i',
            'findings' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'systole' => 'nullable|integer|min:0|max:300',
            'diastole' => 'nullable|integer|min:0|max:300',
            'heart_rate' => 'nullable|integer|min:0|max:250',
            'respiration_rate' => 'nullable|integer|min:0|max:100',
            'temperature' => 'nullable|numeric|min:35|max:42',
            'blood_type' => 'nullable|string|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Pasien harus dipilih.',
            'patient_id.exists' => 'Pasien tidak ditemukan.',
            'examination_date.required' => 'Tanggal pemeriksaan harus diisi.',
            'findings.required' => 'Temuan pemeriksaan harus diisi.',
            'file.mimes' => 'File harus berformat PDF atau gambar.',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ];
    }
}
