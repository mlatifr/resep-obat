@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Buat Resep</h1>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Pemeriksaan</h2>
        <p><strong>Pasien:</strong> {{ $examination->patient->name }}</p>
        <p><strong>Tanggal Pemeriksaan:</strong> {{ $examination->examination_date->format('d/m/Y H:i') }}</p>
    </div>

    <form action="{{ route('doctor.prescriptions.store') }}" method="POST" id="prescriptionForm" class="space-y-6">
        @csrf
        <input type="hidden" name="examination_id" value="{{ $examination->id }}">

        <!-- Prescription Items -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Daftar Obat</h2>
            <div id="items-container" class="space-y-4">
                <div class="item-row bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Obat</label>
                            <input type="text" name="items[0][medicine_name]" placeholder="Nama obat" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 medicine-name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input type="number" name="items[0][quantity]" placeholder="Jumlah" required min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga Satuan</label>
                            <input type="number" name="items[0][unit_price]" placeholder="Harga" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 bg-gray-100">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Instruksi Penggunaan</label>
                        <textarea name="items[0][instructions]" placeholder="Contoh: 3x sehari sebelum makan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" rows="2"></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="button" class="remove-item bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Hapus</button>
                    </div>
                </div>
            </div>

            <button type="button" id="addItemBtn" class="mt-4 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">+ Tambah Obat</button>
        </div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Tambahan (Opsional)</label>
            <textarea name="notes" id="notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" placeholder="Catatan untuk apoteker atau pasien..."></textarea>
        </div>

        <!-- Total -->
        <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-lg font-semibold"><strong>Total Harga:</strong> Rp <span id="totalPrice">0</span></p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Resep</button>
            <a href="{{ route('doctor.examinations.show', $examination) }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCount = 1;

    function updateTotalPrice() {
        let total = 0;
        document.querySelectorAll('.item-row input[name*="[quantity]"]').forEach((qty, index) => {
            const price = document.querySelector(`.item-row:nth-child(${index + 1}) input[name*="[unit_price]"]`);
            if (price && qty.value) {
                total += parseFloat(price.value || 0) * parseInt(qty.value || 0);
            }
        });
        document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
    }

    document.getElementById('addItemBtn').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newItem = document.querySelector('.item-row').cloneNode(true);
        
        // Update input names
        newItem.querySelectorAll('input, textarea').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, `[${itemCount}]`);
            input.value = '';
        });

        // Attach remove event
        newItem.querySelector('.remove-item').addEventListener('click', function() {
            newItem.remove();
            updateTotalPrice();
        });

        container.appendChild(newItem);
        itemCount++;
    });

    // Remove item event
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.item-row').remove();
            updateTotalPrice();
        });
    });

    // Update price when quantity changes
    document.querySelectorAll('input[name*="[quantity]"]').forEach(input => {
        input.addEventListener('change', updateTotalPrice);
    });
});
</script>
@endsection
