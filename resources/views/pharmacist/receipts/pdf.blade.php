<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resi Pembayaran - {{ $payment->receipt_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .receipt {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
        }
        .info div {
            margin-bottom: 8px;
            font-size: 13px;
        }
        .label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 12px;
        }
        table th {
            background-color: #f0f0f0;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table td.right {
            text-align: right;
        }
        .total {
            background-color: #f0f0f0;
            font-weight: bold;
            margin-top: 15px;
            text-align: right;
            padding: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            border-top: 1px solid #ccc;
            padding-top: 15px;
            font-size: 11px;
            color: #666;
        }
        .item-row.total td {
            background-color: #e8f4f8;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <h1>{{ $companyName }}</h1>
            <p>{{ $companyAddress }}</p>
            <p>Telepon: {{ $companyPhone }}</p>
            <h2 style="margin-top: 10px;">RESI PEMBAYARAN</h2>
        </div>

        <!-- Payment Info -->
        <div class="info">
            <div><span class="label">Nomor Resi</span>: {{ $payment->receipt_number }}</div>
            <div><span class="label">Tanggal</span>: {{ $payment->paid_at?->format('d/m/Y H:i') ?? $payment->created_at->format('d/m/Y H:i') }}</div>
            <div><span class="label">Petugas</span>: {{ $payment->pharmacist->name }}</div>
        </div>

        <hr>

        <!-- Patient Info -->
        <div class="info">
            <div style="font-weight: bold; margin-bottom: 10px;">DATA PASIEN</div>
            <div><span class="label">Nama</span>: {{ $payment->prescription->examination->patient->name }}</div>
            <div><span class="label">NIK</span>: {{ $payment->prescription->examination->patient->nik }}</div>
            <div><span class="label">Nomor Telepon</span>: {{ $payment->prescription->examination->patient->phone }}</div>
            <div><span class="label">Dokter Pemeriksa</span>: {{ $payment->prescription->doctor->name }}</div>
        </div>

        <hr>

        <!-- Items -->
        <div style="font-weight: bold; margin-bottom: 10px;">DETAIL PEMBAYARAN</div>
        <table>
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th style="width: 60px; text-align: center">Qty</th>
                    <th style="width: 100px; text-align: right">Harga Satuan</th>
                    <th style="width: 100px; text-align: right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->prescription->items as $item)
                    <tr>
                        <td>{{ $item->medicine_name }}</td>
                        <td style="text-align: center">{{ $item->quantity }}</td>
                        <td class="right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="item-row total">
                    <td colspan="3" style="text-align: right">TOTAL PEMBAYARAN:</td>
                    <td class="right">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Payment Method -->
        <div class="info">
            <div><span class="label">Metode Pembayaran</span>: {{ ucfirst($payment->payment_method) }}</div>
            <div><span class="label">Status</span>: {{ ucfirst($payment->status) }}</div>
        </div>

        <!-- Notes -->
        @if($payment->notes)
            <hr>
            <div class="info">
                <div style="font-weight: bold;">CATATAN:</div>
                <div>{{ $payment->notes }}</div>
            </div>
        @endif

        <div class="footer">
            <p>Terima kasih atas pembayaran Anda.</p>
            <p>Resi ini adalah bukti pembayaran yang sah</p>
            <p style="margin-top: 20px;">Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
