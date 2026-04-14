@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Pasien</h1>
        <a href="{{ route('patients.create') }}" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">+ Tambah Pasien</a>
    </div>

    @if($patients->count() > 0)
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3 text-left">Nama</th>
                    <th class="border p-3 text-left">NIK</th>
                    <th class="border p-3 text-left">Nomor Telepon</th>
                    <th class="border p-3 text-left">Email</th>
                    <th class="border p-3 text-left">Jenis Kelamin</th>
                    <th class="border p-3 text-left">Tanggal Lahir</th>
                    <th class="border p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-3">{{ $patient->name }}</td>
                        <td class="border p-3">{{ $patient->nik }}</td>
                        <td class="border p-3">{{ $patient->phone }}</td>
                        <td class="border p-3">{{ $patient->email ?? '-' }}</td>
                        <td class="border p-3">{{ ucfirst($patient->gender) }}</td>
                        <td class="border p-3">{{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('d/m/Y') : '-' }}</td>
                        <td class="border p-3">
                            <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:underline">Lihat</a>
                            | <a href="{{ route('patients.edit', $patient) }}" class="text-yellow-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    @else
        <p class="text-gray-500">Belum ada data pasien.</p>
    @endif
</div>
@endsection
