@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Buat Resep</h1>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">Pemeriksaan</h2>
        <p><strong>Pasien:</strong> {{ $examination->patient->name }}</p>
        <p><strong>Tanggal Pemeriksaan:</strong> {{ $examination->examination_date->format('d/m/Y H:i') }}</p>
    </div>

    @if(empty($medicines))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            Tidak dapat mengambil daftar obat dari API eksternal. Periksa koneksi atau konfigurasi token.
        </div>
    @endif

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
                            <select name="items[0][medicine_id]" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 medicine-select">
                                <option value="">Pilih obat</option>
                                @foreach($medicines as $medicine)
                                    <option value="{{ $medicine['id'] }}">{{ $medicine['name'] }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="items[0][medicine_name]" class="medicine-name" value="">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                            <input type="number" name="items[0][quantity]" placeholder="Jumlah" required min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 quantity-input">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga Satuan</label>
                            <input type="number" name="items[0][unit_price]" placeholder="Harga" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 bg-gray-100 unit-price">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Instruksi Penggunaan</label>
                        <textarea name="items[0][instructions]" placeholder="Contoh: 3x sehari sebelum makan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" rows="2"></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="button" class="remove-item bg-red-600 text-black px-4 py-2 rounded hover:bg-red-700">Hapus</button>
                    </div>
                </div>
            </div>

            <button type="button" id="addItemBtn" class="mt-4 bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">+ Tambah Obat</button>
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
            <button type="submit" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Resep</button>
            <a href="{{ route('doctor.examinations.show', $examination) }}" class="bg-gray-600 text-black px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCount = 1;

    function updateTotalPrice() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach((row) => {
            const qty = row.querySelector('.quantity-input');
            const price = row.querySelector('.unit-price');
            if (qty && price && qty.value) {
                total += parseFloat(price.value || 0) * parseInt(qty.value || 0);
            }
        });
        document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
    }

    function fetchPrice(select) {
        const row = select.closest('.item-row');
        const hiddenName = row.querySelector('.medicine-name');
        const unitPrice = row.querySelector('.unit-price');
        const medicineId = select.value;
        hiddenName.value = select.options[select.selectedIndex]?.text || '';

        if (!medicineId) {
            unitPrice.value = '';
            updateTotalPrice();
            return;
        }

        // Get examination date from the form
        const examinationDate = document.querySelector('input[name="examination_date"]')?.value || '{{ $examination->examination_date->format('Y-m-d\TH:i') }}';

        console.log('Fetching prices for medicine:', {
            medicineId: medicineId,
            examinationDate: examinationDate,
            url: `/api/medicines/${medicineId}/prices`
        });

        fetch(`/api/medicines/${medicineId}/prices`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        })
            .then(response => {
                console.log('Price API response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Price API response data:', data);

                // Find current price based on examination date
                const currentPrice = findCurrentPrice(data.prices, examinationDate);
                unitPrice.value = currentPrice ?? 0;
                updateTotalPrice();
            })
            .catch(error => {
                console.error('Error fetching price:', error);
                unitPrice.value = 0;
                updateTotalPrice();
            });
    }

    function findCurrentPrice(prices, targetDate) {
        if (!prices || !Array.isArray(prices) || !targetDate) {
            return null;
        }

        const target = new Date(targetDate);

        for (const price of prices) {
            const startDateStr = price.start_date?.value || price.start_date;
            const endDateStr = price.end_date?.value || price.end_date;

            if (!startDateStr || !endDateStr) continue;

            try {
                const startDate = new Date(startDateStr);
                const endDate = new Date(endDateStr);

                if (target >= startDate && target <= endDate) {
                    return price.unit_price || 0;
                }
            } catch (e) {
                console.warn('Error parsing dates for price:', price, e);
                continue;
            }
        }

        return null;
    }

    function registerRow(row) {
        const select = row.querySelector('.medicine-select');
        const qty = row.querySelector('.quantity-input');
        const remove = row.querySelector('.remove-item');

        if (select) {
            select.addEventListener('change', function() {
                fetchPrice(this);
            });
        }

        if (qty) {
            qty.addEventListener('input', updateTotalPrice);
        }

        if (remove) {
            remove.addEventListener('click', function() {
                row.remove();
                updateTotalPrice();
            });
        }
    }

    registerRow(document.querySelector('.item-row'));

    document.getElementById('addItemBtn').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const template = document.querySelector('.item-row');
        const newItem = template.cloneNode(true);

        newItem.querySelectorAll('input, textarea, select').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, `[${itemCount}]`);
            if (input.tagName.toLowerCase() === 'select') {
                input.selectedIndex = 0;
            } else {
                input.value = '';
            }
        });

        registerRow(newItem);
        container.appendChild(newItem);
        itemCount++;
    });
});
</script>
@endsection
