@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Data Pasien</h1>
        <a href="{{ route('patients.index') }}" class="text-blue-600 hover:underline">Kembali ke Daftar</a>
    </div>

    <!-- Patient Info -->
    <div class="bg-blue-50 p-6 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pasien</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Nama</p>
                <p class="text-lg font-semibold">{{ $patient->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">NIK</p>
                <p class="text-lg font-semibold">{{ $patient->nik }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Nomor Telepon</p>
                <p class="text-lg font-semibold">{{ $patient->phone }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Email</p>
                <p class="text-lg font-semibold">{{ $patient->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Jenis Kelamin</p>
                <p class="text-lg font-semibold">{{ ucfirst($patient->gender) }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Tanggal Lahir</p>
                <p class="text-lg font-semibold">{{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') : '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-gray-600 text-sm">Alamat</p>
                <p class="text-lg font-semibold">{{ $patient->address ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- History -->
    <div class="bg-gray-50 p-6 rounded-lg">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Pemeriksaan</h2>

        @if($patient->examinations->count() > 0)
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Tanggal Pemeriksaan</th>
                        <th class="border p-3 text-left">Dokter</th>
                        <th class="border p-3 text-left">Status</th>
                        <th class="border p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patient->examinations as $exam)
                        <tr class="hover:bg-gray-100">
                            <td class="border p-3">{{ $exam->examination_date ? $exam->examination_date->format('d/m/Y H:i') : '-' }}</td>
                            <td class="border p-3">{{ $exam->doctor->name }}</td>
                            <td class="border p-3">
                                <span class="px-3 py-1 rounded-full text-sm {{ $exam->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($exam->status) }}
                                </span>
                            </td>
                            <td class="border p-3">
                                <a href="{{ route('doctor.examinations.show', $exam) }}" class="text-blue-600 hover:underline">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">Belum ada riwayat pemeriksaan.</p>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex gap-4">
        <a href="{{ route('patients.edit', $patient) }}" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Edit Data</a>
        <a href="{{ route('patients.index') }}" class="bg-gray-600 text-black px-6 py-2 rounded-lg hover:bg-gray-700">Kembali</a>
    </div>
</div>
@endsection
