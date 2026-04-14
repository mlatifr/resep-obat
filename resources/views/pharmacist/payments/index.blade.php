@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar Pembayaran</h1>

    @if($payments->count() > 0)
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3 text-left">Nomor Resi</th>
                    <th class="border p-3 text-left">Pasien</th>
                    <th class="border p-3 text-right">Total Pembayaran</th>
                    <th class="border p-3 text-left">Metode</th>
                    <th class="border p-3 text-left">Status</th>
                    <th class="border p-3 text-left">Tanggal</th>
                    <th class="border p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $payment->receipt_number }}</td>
                        <td class="border p-3">{{ $payment->prescription->examination->patient->name }}</td>
                        <td class="border p-3 text-right">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                        <td class="border p-3">{{ ucfirst($payment->payment_method) }}</td>
                        <td class="border p-3">
                            <span class="px-3 py-1 rounded-full text-sm {{ $payment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="border p-3">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border p-3">
                            <a href="{{ route('pharmacist.payments.show', $payment) }}" class="text-blue-600 hover:underline">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $payments->links() }}
        </div>
    @else
        <p class="text-gray-500">Belum ada riwayat pembayaran.</p>
    @endif
</div>
@endsection
