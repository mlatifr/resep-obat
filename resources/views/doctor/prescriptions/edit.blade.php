@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Resep</h1>

    @if(!$prescription->canBeModified())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            Resep ini sudah tidak bisa diubah karena telah dilayani apoteker.
        </div>
    @else
        <div class="bg-blue-50 p-4 rounded-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Pemeriksaan</h2>
            <p><strong>Pasien:</strong> {{ $prescription->examination->patient->name }}</p>
            <p><strong>Tanggal Pemeriksaan:</strong> {{ $prescription->examination->examination_date->format('d/m/Y H:i') }}</p>
        </div>

        <form action="{{ route('doctor.prescriptions.update', $prescription) }}" method="POST" id="prescriptionForm" class="space-y-6">
            @csrf
            @method('PATCH')
            <input type="hidden" name="examination_id" value="{{ $prescription->examination_id }}"

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <strong class="font-semibold">Terdapat kesalahan pada form:</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Prescription Items -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Daftar Obat</h2>
                <div id="items-container" class="space-y-4">
                    @foreach($prescription->items as $index => $item)
                        <div class="item-row bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Obat</label>
                                    <select name="items[{{ $index }}][medicine_id]" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 medicine-select">
                                        <option value="">Pilih obat</option>
                                        @foreach($medicines as $medicine)
                                            <option value="{{ $medicine['id'] }}" {{ $medicine['id'] === $item->medicine_id ? 'selected' : '' }}>{{ $medicine['name'] }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="items[{{ $index }}][medicine_name]" class="medicine-name" value="{{ $item->medicine_name }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                                    <input type="number" name="items[{{ $index }}][quantity]" placeholder="Jumlah" required min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 quantity-input" value="{{ $item->quantity }}">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Harga Satuan</label>
                                    <input type="number" name="items[{{ $index }}][unit_price]" placeholder="Harga" readonly class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2 bg-gray-100 unit-price" value="{{ $item->unit_price }}">
                                </div>
                            </div>
                            <input type="hidden" name="items[{{ $index }}][total_price]" class="total-price" value="{{ $item->total_price }}">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Instruksi Penggunaan</label>
                                <textarea name="items[{{ $index }}][instructions]" placeholder="Contoh: 3x sehari sebelum makan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" rows="2">{{ $item->instructions }}</textarea>
                            </div>
                            <div class="mt-4">
                                <button type="button" class="remove-item bg-red-600 text-black px-4 py-2 rounded hover:bg-red-700">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="addItemBtn" class="mt-4 bg-green-600 text-black px-6 py-2 rounded-lg hover:bg-green-700">+ Tambah Obat</button>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" id="notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2" placeholder="Catatan untuk apoteker atau pasien...">{{ $prescription->notes }}</textarea>
            </div>

            <!-- Total -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-lg font-semibold"><strong>Total Harga:</strong> Rp <span id="totalPrice">{{ number_format($prescription->getTotalAmount(), 0, ',', '.') }}</span></p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                <a href="{{ route('doctor.prescriptions.show', $prescription) }}" class="bg-gray-600 text-black px-6 py-2 rounded-lg hover:bg-gray-700">Batal</a>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Edit prescription page script loaded');
            let itemCount = {{ $prescription->items->count() }};

            const prescriptionForm = document.getElementById('prescriptionForm');
            if (prescriptionForm) {
                prescriptionForm.addEventListener('submit', function(event) {
                    console.log('prescriptionForm submit triggered', {
                        action: prescriptionForm.action,
                        method: prescriptionForm.method,
                        itemCount: itemCount,
                        items: Array.from(document.querySelectorAll('.item-row')).map((row) => ({
                            medicine_id: row.querySelector('.medicine-select')?.value,
                            quantity: row.querySelector('.quantity-input')?.value,
                            unit_price: row.querySelector('.unit-price')?.value,
                            total_price: row.querySelector('.total-price')?.value,
                        })),
                    });
                });
            }

            const submitButton = document.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.addEventListener('click', function() {
                    console.log('Save button clicked');
                });
            }

            function updateTotalPrice() {
                let total = 0;
                document.querySelectorAll('.item-row').forEach((row) => {
                    const qtyInput = row.querySelector('.quantity-input');
                    const priceInput = row.querySelector('.unit-price');
                    const totalPriceInput = row.querySelector('.total-price');
                    if (qtyInput && priceInput && qtyInput.value) {
                        const qtyValue = parseInt(qtyInput.value || 0);
                        const priceValue = parseFloat(priceInput.value || 0);
                        const rowTotal = priceValue * qtyValue;
                        console.log('Row calculation (edit):', { qtyValue, priceValue, rowTotal });
                        if (totalPriceInput) {
                            totalPriceInput.value = rowTotal;
                        }
                        total += rowTotal;
                    } else if (totalPriceInput) {
                        totalPriceInput.value = 0;
                    }
                });
                console.log('Total price calculated (edit):', total);
                document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
            }

            function fetchPrice(select) {
                const row = select.closest('.item-row');
                const hiddenName = row.querySelector('.medicine-name');
                const unitPrice = row.querySelector('.unit-price');
                const medicineId = select.value;
                hiddenName.value = select.selectedOptions[0]?.text || '';

                if (!medicineId) {
                    unitPrice.value = '';
                    updateTotalPrice();
                    return;
                }

                // Use today's date for price calculation
                const today = new Date().toISOString();

                console.log('Fetching prices for medicine (edit):', {
                    medicineId: medicineId,
                    todayDate: today,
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
                        console.log('Price API response status (edit):', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Price API response data (edit):', data);

                        // Find current price based on today's date
                        const currentPrice = findCurrentPrice(data.prices, today);
                        console.log('Current price found (edit):', currentPrice);
                        unitPrice.value = currentPrice ?? 0;
                        console.log('Unit price set to (edit):', unitPrice.value);
                        updateTotalPrice();
                    })
                    .catch(error => {
                        console.error('Error fetching price (edit):', error);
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
                    // Handle different date formats from API
                    let startDateStr, endDateStr;

                    if (typeof price.start_date === 'object' && price.start_date?.value) {
                        startDateStr = price.start_date.value;
                    } else if (typeof price.start_date === 'string') {
                        startDateStr = price.start_date;
                    } else {
                        console.warn('Invalid start_date format (edit):', price.start_date);
                        continue;
                    }

                    if (price.end_date === null || price.end_date === undefined) {
                        endDateStr = null;
                    } else if (typeof price.end_date === 'object' && price.end_date?.value) {
                        endDateStr = price.end_date.value;
                    } else if (typeof price.end_date === 'string') {
                        endDateStr = price.end_date;
                    } else {
                        console.warn('Invalid end_date format (edit):', price.end_date);
                        endDateStr = null;
                    }

                    if (!startDateStr) continue;

                    try {
                        const startDate = new Date(startDateStr);
                        const endDate = endDateStr ? new Date(endDateStr) : null;

                        // If end_date is null, it means the price is valid from start_date onwards
                        if (endDate === null) {
                            if (target >= startDate) {
                                console.log('Found price with no end date (edit):', price.unit_price);
                                return price.unit_price || 0;
                            }
                        } else {
                            if (target >= startDate && target <= endDate) {
                                console.log('Found price in range (edit):', price.unit_price, 'for date:', targetDate);
                                return price.unit_price || 0;
                            }
                        }
                    } catch (e) {
                        console.warn('Error parsing dates for price (edit):', price, e);
                        continue;
                    }
                }

                console.log('No valid price found for date (edit):', targetDate);
                return null;
            }

            function registerRow(row) {
                const select = row.querySelector('.medicine-select');
                const qty = row.querySelector('.quantity-input');
                const remove = row.querySelector('.remove-item');

                if (select) {
                    select.addEventListener('change', function() {
                        console.log('Medicine selected (edit), fetching price...');
                        fetchPrice(this);
                    });
                }

                if (qty) {
                    qty.addEventListener('input', function() {
                        console.log('Quantity changed (edit), updating total price...');
                        updateTotalPrice();
                    });
                }

                if (remove) {
                    remove.addEventListener('click', function() {
                        row.remove();
                        updateTotalPrice();
                    });
                }
            }

            document.querySelectorAll('.item-row').forEach((row, index) => {
                registerRow(row);
                const select = row.querySelector('.medicine-select');

                if (select && select.value) {
                    console.log('Auto-fetching price for existing selected medicine (edit):', select.value);
                    fetchPrice(select);
                }
            });

            updateTotalPrice();

            document.getElementById('addItemBtn').addEventListener('click', function() {
                const container = document.getElementById('items-container');
                const template = document.querySelector('.item-row');
                const newItem = template.cloneNode(true);

                newItem.querySelectorAll('input, textarea, select').forEach(input => {
                    input.name = input.name.replace(/\[\d+\]/, `[${itemCount}]`);
                    if (input.tagName.toLowerCase() === 'select') {
                        input.selectedIndex = 0;
                    } else if (input.type !== 'hidden') {
                        input.value = '';
                    } else if (input.classList.contains('total-price')) {
                        input.value = '0';
                    }
                });

                registerRow(newItem);
                container.appendChild(newItem);
                itemCount++;
            });
        });
        </script>
    @endif
</div>
@endsection
