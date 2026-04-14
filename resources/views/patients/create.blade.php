@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">➕ Tambah Pasien Baru</h1>
        <p class="text-gray-600">Isi data pasien dengan lengkap untuk memulai pemeriksaan</p>
    </div>

    <form action="{{ route('patients.store') }}" method="POST" class="space-y-6 max-w-2xl">
        @csrf

        <!-- NIK -->
        <div>
            <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">
                NIK (16 digit) <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nik" id="nik" maxlength="16" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg"
                   placeholder="Masukkan 16 digit NIK">
            @error('nik') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg"
                   placeholder="Masukkan nama lengkap pasien">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Telepon <span class="text-red-500">*</span>
            </label>
            <input type="tel" name="phone" id="phone" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg"
                   placeholder="Contoh: 081234567890">
            @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email (Opsional)</label>
            <input type="email" name="email" id="email"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg"
                   placeholder="contoh@email.com">
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Gender -->
        <div>
            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">
                Jenis Kelamin <span class="text-red-500">*</span>
            </label>
            <select name="gender" id="gender" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg">
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="male">👨 Laki-laki</option>
                <option value="female">👩 Perempuan</option>
            </select>
            @error('gender') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Date of Birth -->
        <div>
            <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">
                Tanggal Lahir <span class="text-red-500">*</span>
            </label>
            <input type="date" name="date_of_birth" id="date_of_birth" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg">
            @error('date_of_birth') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat (Opsional)</label>
            <textarea name="address" id="address" rows="4"
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-3 text-lg"
                      placeholder="Masukkan alamat lengkap pasien"></textarea>
            @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-6 border-t border-gray-200">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-black font-bold py-3 px-8 rounded-lg shadow-lg transition duration-200 transform hover:scale-105">
                💾 Simpan Pasien
            </button>
            <a href="{{ route('patients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-black font-bold py-3 px-8 rounded-lg shadow-lg transition duration-200">
                ❌ Batal
            </a>
        </div>
    </form>
</div>
@endsection
