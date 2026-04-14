@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Detail Pemeriksaan</h1>
        <a href="{{ route('doctor.dashboard') }}" class="text-blue-600 hover:underline">Kembali</a>
    </div>

    <!-- Patient Info -->
    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Informasi Pasien</h2>
        <p><strong>Nama:</strong> {{ $examination->patient->name }}</p>
        <p><strong>NIK:</strong> {{ $examination->patient->nik }}</p>
        <p><strong>Nomor Telepon:</strong> {{ $examination->patient->phone }}</p>
        <p><strong>Tanggal Lahir:</strong> {{ $examination->patient->date_of_birth ? \Carbon\Carbon::parse($examination->patient->date_of_birth)->format('d/m/Y') : '-' }}</p>
    </div>

    <!-- Examination Info -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Data Pemeriksaan</h2>
        <p><strong>Tanggal Pemeriksaan:</strong> {{ $examination->examination_date->format('d/m/Y H:i') }}</p>
        <p><strong>Status:</strong> 
            <span class="px-3 py-1 rounded-full text-sm {{ $examination->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ ucfirst($examination->status) }}
            </span>
        </p>
    </div>

    <!-- Vital Signs -->
    @if($examination->vitalSigns)
        <div class="bg-purple-50 p-4 rounded-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Tanda-Tanda Vital</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @if($examination->vitalSigns->height)
                    <div><strong>Tinggi:</strong> {{ $examination->vitalSigns->height }} cm</div>
                @endif
                @if($examination->vitalSigns->weight)
                    <div><strong>Berat:</strong> {{ $examination->vitalSigns->weight }} kg</div>
                @endif
                @if($examination->vitalSigns->systole && $examination->vitalSigns->diastole)
                    <div><strong>TD:</strong> {{ $examination->vitalSigns->systole }}/{{ $examination->vitalSigns->diastole }} mmHg</div>
                @endif
                @if($examination->vitalSigns->heart_rate)
                    <div><strong>Detak:</strong> {{ $examination->vitalSigns->heart_rate }} bpm</div>
                @endif
                @if($examination->vitalSigns->respiration_rate)
                    <div><strong>Pernapasan:</strong> {{ $examination->vitalSigns->respiration_rate }} rpm</div>
                @endif
                @if($examination->vitalSigns->temperature)
                    <div><strong>Suhu:</strong> {{ $examination->vitalSigns->temperature }} °C</div>
                @endif
                @if($examination->vitalSigns->blood_type)
                    <div><strong>Golongan Darah:</strong> {{ $examination->vitalSigns->blood_type }}</div>
                @endif
            </div>
        </div>
    @endif

    <!-- Findings -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Hasil Pemeriksaan</h2>
        <p class="whitespace-pre-wrap">{{ $examination->findings }}</p>
    </div>

    <!-- Prescription -->
    @if($examination->prescription)
        <div class="bg-green-50 p-4 rounded-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Resep yang Diberikan</h2>
            <p><strong>Status:</strong> 
                <span class="px-3 py-1 rounded-full text-sm {{ $examination->prescription->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ ucfirst($examination->prescription->status) }}
                </span>
            </p>
            <a href="{{ route('doctor.prescriptions.show', $examination->prescription) }}" class="text-blue-600 hover:underline mt-4 inline-block">Lihat Resep Lengkap →</a>
        </div>
    @else
        <div class="bg-yellow-50 p-4 rounded-lg mb-6">
            <div class="flex justify-between items-center">
                <p class="text-yellow-800">Belum ada resep untuk pemeriksaan ini.</p>
                <a href="{{ route('doctor.prescriptions.create', $examination) }}" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Buat Resep</a>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex gap-4">
        <a href="{{ route('doctor.examinations.edit', $examination) }}" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Edit</a>
        @if(!$examination->prescription)
            <a href="{{ route('doctor.prescriptions.create', $examination) }}" class="bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">Buat Resep</a>
        @endif
    </div>
</div>
@endsection
