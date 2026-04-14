@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Detail Pembayaran</h1>
        <a href="{{ route('pharmacist.payments.index') }}" class="text-blue-600 hover:underline">Kembali ke Daftar</a>
    </div>

    <!-- Payment Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-green-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Informasi Pembayaran</h2>
            <p><strong>Nomor Resi:</strong> {{ $payment->receipt_number }}</p>
            <p><strong>Total Pembayaran:</strong> <strong class="text-2xl text-green-600">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</strong></p>
            <p><strong>Metode Pembayaran:</strong> {{ ucfirst($payment->payment_method) }}</p>
            <p><strong>Status:</strong> 
                <span class="px-3 py-1 rounded-full text-sm {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </p>
        </div>

        <div class="bg-blue-50 p-4 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Informasi Pasien</h2>
            <p><strong>Nama:</strong> {{ $payment->prescription->examination->patient->name }}</p>
            <p><strong>NIK:</strong> {{ $payment->prescription->examination->patient->nik }}</p>
            <p><strong>Nomor Telepon:</strong> {{ $payment->prescription->examination->patient->phone }}</p>
            <p><strong>Apoteker:</strong> {{ $payment->pharmacist->name }}</p>
        </div>
    </div>

    <!-- Prescription Items -->
    <div class="bg-gray-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Daftar Obat yang Dibayarkan</h2>
        
        @if($payment->prescription->items->count() > 0)
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-3 text-left">Nama Obat</th>
                        <th class="border p-3 text-center">Jumlah</th>
                        <th class="border p-3 text-right">Harga Satuan</th>
                        <th class="border p-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payment->prescription->items as $item)
                        <tr class="hover:bg-gray-100">
                            <td class="border p-3">{{ $item->medicine_name }}</td>
                            <td class="border p-3 text-center">{{ $item->quantity }}</td>
                            <td class="border p-3 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="border p-3 text-right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="bg-blue-50 font-semibold">
                        <td colspan="3" class="border p-3 text-right">Total:</td>
                        <td class="border p-3 text-right">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4">
        @if($payment->status === 'pending')
            <form action="{{ route('pharmacist.payments.complete', $payment) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Selesaikan Pembayaran</button>
            </form>
        @endif
        <a href="{{ route('pharmacist.payments.receipt', $payment) }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700" target="_blank">Unduh Resi PDF</a>
    </div>
</div>
@endsection
