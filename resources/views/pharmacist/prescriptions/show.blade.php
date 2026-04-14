@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Detail Resep</h1>
        <a href="{{ route('pharmacist.prescriptions.index') }}" class="text-blue-600 hover:underline">Kembali</a>
    </div>

    <!-- Patient & Prescription Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Informasi Pasien</h2>
            <p><strong>Nama:</strong> {{ $prescription->examination->patient->name }}</p>
            <p><strong>NIK:</strong> {{ $prescription->examination->patient->nik }}</p>
            <p><strong>Nomor Telepon:</strong> {{ $prescription->examination->patient->phone }}</p>
            <p><strong>Alamat:</strong> {{ $prescription->examination->patient->address ?? '-' }}</p>
        </div>

        <div class="bg-green-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Status Resep</h2>
            <p><strong>Dokter:</strong> {{ $prescription->doctor->name }}</p>
            <p><strong>Status:</strong> 
                <span class="px-3 py-1 rounded-full text-sm {{ $prescription->status === 'completed' ? 'bg-green-100 text-green-800' : ($prescription->status === 'served' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                    {{ ucfirst($prescription->status) }}
                </span>
            </p>
            <p><strong>Dibuat:</strong> {{ $prescription->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <!-- Prescription Items -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Daftar Obat</h2>
        
        @if($prescription->items->count() > 0)
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Nama Obat</th>
                        <th class="border p-3 text-center">Jumlah</th>
                        <th class="border p-3 text-right">Harga Satuan</th>
                        <th class="border p-3 text-right">Total</th>
                        <th class="border p-3 text-left">Instruksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescription->items as $item)
                        <tr class="hover:bg-gray-100">
                            <td class="border p-3">{{ $item->medicine_name }}</td>
                            <td class="border p-3 text-center">{{ $item->quantity }}</td>
                            <td class="border p-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="border p-3 text-right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                            <td class="border p-3 text-sm">{{ $item->instructions ?? '-' }}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-blue-50 font-semibold">
                        <td colspan="3" class="border p-3 text-right">Total:</td>
                        <td class="border p-3 text-right">Rp {{ number_format($prescription->getTotalAmount(), 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        @else
            <p class="text-gray-500">Belum ada obat dalam resep ini.</p>
        @endif
    </div>

    <!-- Notes -->
    @if($prescription->notes)
        <div class="bg-yellow-50 p-4 rounded-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Catatan dari Dokter</h2>
            <p>{{ $prescription->notes }}</p>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex gap-4">
        @if($prescription->status === 'pending')
            <form action="{{ route('pharmacist.prescriptions.serve', $prescription) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Mulai Melayani</button>
            </form>
            <a href="{{ route('pharmacist.payments.create', $prescription) }}" class="bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">Proses Pembayaran</a>
        @else
            <a href="{{ route('pharmacist.payments.create', $prescription) }}" class="bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">Proses Pembayaran</a>
        @endif
    </div>
</div>
@endsection
