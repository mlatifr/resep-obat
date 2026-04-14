@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Buat Pemeriksaan Baru</h1>
        <a href="{{ route('doctor.dashboard') }}" class="bg-gray-500 text-black px-4 py-2 rounded-lg hover:bg-gray-600">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Info Alert -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Informasi:</strong> Isi data pemeriksaan dengan lengkap. Tanggal pemeriksaan akan mempengaruhi harga obat yang diambil dari API eksternal.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('doctor.examinations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Patient Selection -->
        <div>
            <label for="patient_id" class="block text-sm font-medium text-gray-700">Pilih Pasien</label>
            <select name="patient_id" id="patient_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                <option value="">-- Pilih Pasien --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->nik }})</option>
                @endforeach
            </select>
            @error('patient_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Examination Date -->
        <div>
            <label for="examination_date" class="block text-sm font-medium text-gray-700">Tanggal/Waktu Pemeriksaan</label>
            <input type="datetime-local" name="examination_date" id="examination_date" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ now()->format('Y-m-dTH:i') }}">
            @error('examination_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Vital Signs -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Tanda-Tanda Vital</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                    <input type="number" name="height" id="height" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
                    <input type="number" name="weight" id="weight" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="systole" class="block text-sm font-medium text-gray-700">Systole (mmHg)</label>
                    <input type="number" name="systole" id="systole" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="diastole" class="block text-sm font-medium text-gray-700">Diastole (mmHg)</label>
                    <input type="number" name="diastole" id="diastole" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="heart_rate" class="block text-sm font-medium text-gray-700">Detak Jantung (bpm)</label>
                    <input type="number" name="heart_rate" id="heart_rate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="respiration_rate" class="block text-sm font-medium text-gray-700">Laju Pernapasan (rpm)</label>
                    <input type="number" name="respiration_rate" id="respiration_rate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="temperature" class="block text-sm font-medium text-gray-700">Suhu Tubuh (°C)</label>
                    <input type="number" name="temperature" id="temperature" step="0.1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                </div>

                <div>
                    <label for="blood_type" class="block text-sm font-medium text-gray-700">Golongan Darah</label>
                    <select name="blood_type" id="blood_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                        <option value="">-- Pilih --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Findings -->
        <div>
            <label for="findings" class="block text-sm font-medium text-gray-700">Hasil Pemeriksaan</label>
            <textarea name="findings" id="findings" rows="6" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" placeholder="Masukkan hasil pemeriksaan Anda..."></textarea>
            @error('findings') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- File Upload -->
        <div>
            <label for="file" class="block text-sm font-medium text-gray-700">Upload Berkas (Opsional)</label>
            <input type="file" name="file" id="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
            <p class="text-sm text-gray-500 mt-1">Format: PDF atau gambar (max 5MB)</p>
            @error('file') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-6 border-t">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-black font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
                💾 Simpan Pemeriksaan
            </button>
            <a href="{{ route('doctor.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-black font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
                ❌ Batal
            </a>
        </div>
    </form>
</div>
@endsection
