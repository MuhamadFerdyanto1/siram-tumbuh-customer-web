<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $payment['invoice_number'] ?? '' }} — Mitra Rizki</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #26332C; line-height: 1.45; }
        .top { border-bottom: 3px solid #244B3A; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; color: #244B3A; }
        .muted { color: #5A6860; font-size: 10px; }
        .status { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; color: #fff; background: {{ ($payment['status'] ?? '') === 'paid' ? '#244B3A' : '#B45309' }}; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 14px; }
        th, td { border: 1px solid #D4D9CE; padding: 6px 8px; text-align: left; }
        th { background: #ECF2EE; color: #244B3A; font-weight: bold; }
        .right { text-align: right; }
        .summary { width: 55%; margin-left: auto; }
        .footer { margin-top: 24px; font-size: 9px; color: #64748b; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="top">
        <table style="border:0; margin:0;">
            <tr>
                <td style="border:0; padding:0;">
                    <div class="brand">SIRAM TUMBUH — MITRA RIZKI</div>
                    <div class="muted">Tukang Taman &amp; Jasa Lanskap Tropis — Pontianak, Kalimantan Barat</div>
                </td>
                <td style="border:0; padding:0; text-align:right;">
                    <div style="font-size:15px; font-weight:bold; color:#244B3A;">INVOICE</div>
                    <div style="font-weight:bold;">{{ $payment['invoice_number'] ?? '-' }}</div>
                    <span class="status">{{ strtoupper((string) ($payment['status'] ?? 'PENDING')) }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <tr>
            <td width="50%">
                <strong>Ditagihkan Kepada:</strong><br>
                {{ $project['nama_klien'] ?? '-' }}<br>
                {{ $project['klien_email'] ?? '-' }}<br>
                {{ $project['telepon'] ?? '-' }}<br>
                {{ $project['alamat'] ?? '-' }}
            </td>
            <td width="50%">
                <strong>Informasi Transaksi &amp; Proyek:</strong><br>
                Nomor Proyek: #{{ $project['id'] ?? '-' }}<br>
                Order ID: {{ $payment['order_id'] ?? '-' }}<br>
                Metode: {{ strtoupper(str_replace('_', ' ', (string) ($payment['method'] ?? '-'))) }}<br>
                Tanggal Transaksi: {{ $payment['paid_at'] ?? $payment['created_at'] ?? '-' }}<br>
                Dicetak: {{ $printedAt }}
            </td>
        </tr>
    </table>

    <strong style="color:#244B3A;">Rincian Biaya Proyek (RAB)</strong>
    <table>
        <thead>
            <tr>
                <th>Item Pekerjaan / Material</th>
                <th>Qty</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rabItems as $item)
                @php $sub = ((float) ($item['qty'] ?? 0)) * ((float) ($item['harga'] ?? 0)); @endphp
                <tr>
                    <td>{{ $item['nama'] ?? '-' }}</td>
                    <td>{{ $item['qty'] ?? 0 }} {{ $item['satuan'] ?? '' }}</td>
                    <td class="right">Rp {{ number_format((float) ($item['harga'] ?? 0), 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Pembayaran Proyek Taman #{{ $project['id'] ?? '-' }}</td>
                    <td class="right">Rp {{ number_format((float) ($payment['amount'] ?? 0), 0, ',', '.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td><strong>Total Tagihan RAB</strong></td>
            <td class="right">Rp {{ number_format($totalRab > 0 ? $totalRab : (float) ($payment['amount'] ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total Terbayar (Lunas)</strong></td>
            <td class="right">Rp {{ number_format($totalPaid, 0, ',', '.') }}</td>
        </tr>
        <tr style="background:#ECF2EE;">
            <td><strong>Sisa Pembayaran</strong></td>
            <td class="right"><strong>Rp {{ number_format($remainingBalance, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    @if (!empty($projectPayments))
        <strong style="color:#244B3A;">Riwayat Pembayaran Proyek</strong>
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projectPayments as $pp)
                    <tr>
                        <td>{{ $pp['invoice_number'] ?? '-' }}</td>
                        <td>{{ strtoupper(str_replace('_', ' ', (string) ($pp['method'] ?? '-'))) }}</td>
                        <td>{{ strtoupper((string) ($pp['status'] ?? '-')) }}</td>
                        <td>{{ $pp['paid_at'] ?? $pp['created_at'] ?? '-' }}</td>
                        <td class="right">Rp {{ number_format((float) ($pp['amount'] ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Invoice ini diterbitkan secara otomatis oleh sistem Siram Tumbuh — Mitra Rizki Pontianak. Status pembayaran diverifikasi langsung oleh backend sistem.
    </div>
</body>
</html>
