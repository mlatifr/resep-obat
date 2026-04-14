@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar Resep Menunggu</h1>

    @if($prescriptions->count() > 0)
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3 text-left">Namapasien</th>
                    <th class="border p-3 text-left">Dokter</th>
                    <th class="border p-3 text-left">Tanggal Resep</th>
                    <th class="border p-3 text-center">Jumlah Obat</th>
                    <th class="border p-3 text-right">Total Harga</th>
                    <th class="border p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescriptions as $prescription)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $prescription->examination->patient->name }}</td>
                        <td class="border p-3">{{ $prescription->doctor->name }}</td>
                        <td class="border p-3">{{ $prescription->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border p-3 text-center">{{ $prescription->items->count() }}</td>
                        <td class="border p-3 text-right">Rp {{ number_format($prescription->getTotalAmount(), 0, ',', '.') }}</td>
                        <td class="border p-3">
                            <a href="{{ route('pharmacist.prescriptions.show', $prescription) }}" class="text-blue-600 hover:underline">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $prescriptions->links() }}
        </div>
    @else
        <p class="text-gray-500">Tidak ada resep yang menunggu.</p>
    @endif
</div>
@endsection
