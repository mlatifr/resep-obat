@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Pemeriksaan</h1>

    <form action="{{ route('doctor.examinations.update', $examination) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PATCH')

        <!-- Examination Date -->
        <div>
            <label for="examination_date" class="block text-sm font-medium text-gray-700">Tanggal/Waktu Pemeriksaan</label>
            <input type="datetime-local" name="examination_date" id="examination_date" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->examination_date->format('Y-m-dTH:i') }}">
            @error('examination_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Vital Signs -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Tanda-Tanda Vital</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700">Tinggi Badan (cm)</label>
                    <input type="number" name="height" id="height" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->height ?? '' }}">
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700">Berat Badan (kg)</label>
                    <input type="number" name="weight" id="weight" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->weight ?? '' }}">
                </div>

                <div>
                    <label for="systole" class="block text-sm font-medium text-gray-700">Systole (mmHg)</label>
                    <input type="number" name="systole" id="systole" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->systole ?? '' }}">
                </div>

                <div>
                    <label for="diastole" class="block text-sm font-medium text-gray-700">Diastole (mmHg)</label>
                    <input type="number" name="diastole" id="diastole" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->diastole ?? '' }}">
                </div>

                <div>
                    <label for="heart_rate" class="block text-sm font-medium text-gray-700">Detak Jantung (bpm)</label>
                    <input type="number" name="heart_rate" id="heart_rate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->heart_rate ?? '' }}">
                </div>

                <div>
                    <label for="respiration_rate" class="block text-sm font-medium text-gray-700">Laju Pernapasan (rpm)</label>
                    <input type="number" name="respiration_rate" id="respiration_rate" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->respiration_rate ?? '' }}">
                </div>

                <div>
                    <label for="temperature" class="block text-sm font-medium text-gray-700">Suhu Tubuh (°C)</label>
                    <input type="number" name="temperature" id="temperature" step="0.1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $examination->vitalSigns?->temperature ?? '' }}">
                </div>

                <div>
                    <label for="blood_type" class="block text-sm font-medium text-gray-700">Golongan Darah</label>
                    <select name="blood_type" id="blood_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                        <option value="">-- Pilih --</option>
                        <option value="A" {{ $examination->vitalSigns?->blood_type === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ $examination->vitalSigns?->blood_type === 'B' ? 'selected' : '' }}>B</option>
                        <option value="AB" {{ $examination->vitalSigns?->blood_type === 'AB' ? 'selected' : '' }}>AB</option>
                        <option value="O" {{ $examination->vitalSigns?->blood_type === 'O' ? 'selected' : '' }}>O</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Findings -->
        <div>
            <label for="findings" class="block text-sm font-medium text-gray-700">Hasil Pemeriksaan</label>
            <textarea name="findings" id="findings" rows="6" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">{{ $examination->findings }}</textarea>
            @error('findings') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
            <a href="{{ route('doctor.examinations.show', $examination) }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
