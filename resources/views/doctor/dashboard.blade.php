@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard Dokter</h1>

    <!-- Quick Actions Card -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 mb-8 text-black">
        <h2 class="text-xl font-bold mb-4">🚀 Aksi Cepat</h2>
        <p class="mb-4">Mulai dengan membuat pemeriksaan pasien baru atau tambah pasien ke sistem.</p>
        <div class="flex gap-4">
            <a href="{{ route('doctor.examinations.create') }}" class="bg-white text-blue-600 font-bold py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-200">
                ➕ Buat Pemeriksaan Sekarang
            </a>
            <a href="{{ route('patients.create') }}" class="bg-blue-700 text-black font-bold py-2 px-4 rounded-lg hover:bg-blue-800 transition duration-200">
                ➕ Tambah Pasien
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <!-- Stats Cards -->
        <div class="bg-blue-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Total Pemeriksaan</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $examinations->total() }}</p>
        </div>

        <div class="bg-yellow-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Resep Menunggu</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingPrescriptions }}</p>
        </div>

        <div class="bg-green-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Pengguna Sistem</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 mb-8">
        <a href="{{ route('doctor.examinations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-black font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
            ➕ Buat Pemeriksaan Baru
        </a>
        <a href="{{ route('patients.create') }}" class="bg-green-600 hover:bg-green-700 text-black font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
            ➕ Tambah Pasien Baru
        </a>
    </div>

    <!-- Recent Examinations -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Pemeriksaan Terbaru</h2>
        
        @if($examinations->count() > 0)
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Pasien</th>
                        <th class="border p-3 text-left">Tanggal Pemeriksaan</th>
                        <th class="border p-3 text-left">Status</th>
                        <th class="border p-3 text-left">Resep</th>
                        <th class="border p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($examinations as $exam)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-3">{{ $exam->patient->name }}</td>
                            <td class="border p-3">{{ $exam->examination_date->format('d/m/Y H:i') }}</td>
                            <td class="border p-3">
                                <span class="px-3 py-1 rounded-full text-sm {{ $exam->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($exam->status) }}
                                </span>
                            </td>
                            <td class="border p-3">
                                @if($exam->prescription)
                                    <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">Ada</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-800">Belum</span>
                                @endif
                            </td>
                            <td class="border p-3">
                                <a href="{{ route('doctor.examinations.show', $exam) }}" class="text-blue-600 hover:underline">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $examinations->links() }}
            </div>
        @else
            <p class="text-gray-500">Belum ada pemeriksaan.</p>
        @endif
    </div>
</div>
@endsection
