<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nik' => 'required|string|unique:patients|size:16',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:patients',
            'email' => 'nullable|email|max:255',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required' => 'NIK harus diisi.',
            'nik.size' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'name.required' => 'Nama pasien harus diisi.',
            'phone.required' => 'Nomor telepon harus diisi.',
            'phone.unique' => 'Nomor telepon sudah terdaftar.',
            'gender.required' => 'Jenis kelamin harus dipilih.',
            'date_of_birth.required' => 'Tanggal lahir harus diisi.',
            'date_of_birth.before' => 'Tanggal lahir tidak valid.',
        ];
    }
}
