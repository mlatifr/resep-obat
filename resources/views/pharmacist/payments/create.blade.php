@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Proses Pembayaran</h1>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Detail Resep</h2>
        <p><strong>Pasien:</strong> {{ $prescription->examination->patient->name }}</p>
        <p><strong>Total Harga:</strong> <strong class="text-2xl text-blue-600">Rp {{ number_format($prescription->getTotalAmount(), 0, ',', '.') }}</strong></p>
        <p><strong>Jumlah Obat:</strong> {{ $prescription->items->count() }}</p>
    </div>

    <form action="{{ route('pharmacist.payments.store') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="prescription_id" value="{{ $prescription->id }}">

        <!-- Payment Method -->
        <div>
            <label for="payment_method" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                <option value="">-- Pilih Metode --</option>
                <option value="cash">Uang Tunai</option>
                <option value="card">Kartu Kredit/Debit</option>
                <option value="transfer">Transfer Bank</option>
            </select>
            @error('payment_method') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan (Opsional)</label>
            <textarea name="notes" id="notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" placeholder="Catatan tambahan untuk pembayaran ini..."></textarea>
            @error('notes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">Catat Pembayaran</button>
            <a href="{{ route('pharmacist.prescriptions.show', $prescription) }}" class="bg-gray-600 text-black px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
