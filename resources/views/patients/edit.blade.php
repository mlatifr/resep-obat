@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Data Pasien</h1>

    <form action="{{ route('patients.update', $patient) }}" method="POST" class="space-y-6 max-w-2xl">
        @csrf
        @method('PATCH')

        <!-- NIK -->
        <div>
            <label for="nik" class="block text-sm font-medium text-gray-700">NIK (16 digit)</label>
            <input type="text" name="nik" id="nik" maxlength="16" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $patient->nik }}">
            @error('nik') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
            <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $patient->name }}">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="tel" name="phone" id="phone" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $patient->phone }}">
            @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email (Opsional)</label>
            <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $patient->email }}">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Gender -->
        <div>
            <label for="gender" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
            <select name="gender" id="gender" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                <option value="">-- Pilih --</option>
                <option value="male" {{ $patient->gender === 'male' ? 'selected' : '' }}>Laki-laki</option>
                <option value="female" {{ $patient->gender === 'female' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('gender') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Date of Birth -->
        <div>
            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
            <input type="date" name="date_of_birth" id="date_of_birth" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" value="{{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('Y-m-d') : '' }}">
            @error('date_of_birth') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700">Alamat (Opsional)</label>
            <textarea name="address" id="address" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">{{ $patient->address }}</textarea>
            @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
            <a href="{{ route('patients.show', $patient) }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>
@endsection
