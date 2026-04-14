@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard Apoteker</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <!-- Stats Cards -->
        <div class="bg-blue-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Resep Menunggu</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">{{ $pendingPrescriptions->total() }}</p>
        </div>

        <div class="bg-green-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Pembayaran Selesai</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">{{ $completedPayments }}</p>
        </div>

        <div class="bg-purple-50 rounded-lg p-6">
            <h3 class="text-gray-600 text-sm font-medium">Pengguna Sistem</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2">{{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 mb-8">
        <a href="{{ route('pharmacist.prescriptions.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            Lihat Semua Resep
        </a>
        <a href="{{ route('pharmacist.payments.index') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
            Lihat Pembayaran
        </a>
    </div>

    <!-- Pending Prescriptions -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Resep Menunggu Dilayani</h2>
        
        @if($pendingPrescriptions->count() > 0)
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Pasien</th>
                        <th class="border p-3 text-left">Dokter</th>
                        <th class="border p-3 text-left">Tanggal Resep</th>
                        <th class="border p-3 text-left">Total Obat</th>
                        <th class="border p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingPrescriptions as $prescription)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-3">{{ $prescription->examination->patient->name }}</td>
                            <td class="border p-3">{{ $prescription->doctor->name }}</td>
                            <td class="border p-3">{{ $prescription->created_at->format('d/m/Y H:i') }}</td>
                            <td class="border p-3">{{ $prescription->items->count() }} obat</td>
                            <td class="border p-3">
                                <a href="{{ route('pharmacist.prescriptions.show', $prescription) }}" class="text-blue-600 hover:underline">Lihat</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $pendingPrescriptions->links() }}
            </div>
        @else
            <p class="text-gray-500">Tidak ada resep yang menunggu.</p>
        @endif
    </div>
</div>
@endsection
