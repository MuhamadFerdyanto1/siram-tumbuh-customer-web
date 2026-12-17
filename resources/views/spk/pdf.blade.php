<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Estimasi RAB &amp; Rekomendasi SPK SAW — Siram Tumbuh</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #26332C; line-height: 1.45; }
        .header { border-bottom: 3px solid #244B3A; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: bold; color: #244B3A; }
        .sub { font-size: 10px; color: #5A6860; }
        .box { border: 1px solid #D3E0D7; background: #F7F8F4; padding: 10px 12px; margin-bottom: 14px; border-radius: 4px; }
        h2 { font-size: 13px; color: #244B3A; margin: 14px 0 6px; border-bottom: 1px solid #D4D9CE; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; margin-bottom: 12px; }
        th, td { border: 1px solid #D4D9CE; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background: #ECF2EE; color: #244B3A; font-weight: bold; }
        .right { text-align: right; }
        .badge { display: inline-block; background: #244B3A; color: #fff; padding: 2px 6px; font-size: 9px; font-weight: bold; border-radius: 3px; }
        .disclaimer { border: 1px solid #D9C5A1; background: #F2EDE3; padding: 9px 11px; margin-top: 14px; font-size: 10px; color: #6B4E23; }
        .footer { margin-top: 18px; font-size: 9px; color: #64748b; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">SIRAM TUMBUH — MITRA RIZKI</div>
        <div class="sub">Jasa Pembuatan Taman Tropis, Lanskap Adaptif Lahan Gambut &amp; Vertical Garden — Pontianak, Kalimantan Barat</div>
        <div class="sub">Dokumen Rekomendasi SPK SAW &amp; Estimasi Rencana Anggaran Biaya (RAB) &middot; Dicetak: {{ $generatedAt }}</div>
    </div>

    <div class="box">
        <strong>Identitas Pelanggan &amp; Kondisi Lahan</strong>
        <table style="margin-top:6px; margin-bottom:0; background:#fff;">
            <tr>
                <td width="22%"><strong>Nama Pelanggan</strong></td>
                <td width="28%">{{ $customer['name'] }}</td>
                <td width="22%"><strong>Luas Lahan</strong></td>
                <td width="28%">{{ $result['luas_lahan'] ?? '-' }} m² (Skala C4: {{ $result['skala_luas_c4'] ?? '-' }}/5)</td>
            </tr>
            <tr>
                <td><strong>Email / Telepon</strong></td>
                <td>{{ $customer['email'] }} / {{ $customer['phone'] }}</td>
                <td><strong>Orientasi Bidang</strong></td>
                <td>{{ ucfirst($result['bidang'] ?? 'Horizontal') }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>{{ $customer['address'] }}</td>
                <td><strong>Anggaran Maksimal</strong></td>
                <td>Rp {{ number_format((float) ($result['anggaran_maksimal'] ?? 0), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Preferensi SAW</strong></td>
                <td colspan="3">
                    C1 Cahaya: {{ $input['c1'] ?? '-' }}/5 (25%) &middot;
                    C2 Perawatan: {{ $input['c2'] ?? '-' }}/5 (30%) &middot;
                    C4 Skala Luas: {{ $result['skala_luas_c4'] ?? '-' }}/5 (20%) &middot;
                    C5 Fungsi: {{ $input['c5'] ?? '-' }} (25%)
                </td>
            </tr>
        </table>
    </div>

    <h2>Hasil Pemeringkatan Top-{{ count($result['recommendations'] ?? []) }} Tema Taman Tropis</h2>
    @foreach ($result['recommendations'] ?? [] as $rec)
        <div style="margin-bottom: 14px;">
            <p style="margin: 0 0 4px;">
                <span class="badge">RANK #{{ $rec['rank'] }}</span>
                <strong style="font-size:12px; color:#244B3A;"> {{ $rec['theme_code'] }} — {{ $rec['theme_name'] }}</strong>
                &middot; Skor SAW: <strong>{{ $rec['match_percentage'] }}%</strong> (V = {{ $rec['saw_score'] }})
            </p>
            <p style="margin: 0 0 6px; color:#475569;">{{ $rec['design_character'] ?? $rec['description'] }}</p>

            <table>
                <thead>
                    <tr>
                        <th>Komponen Estimasi RAB ({{ $result['luas_lahan'] }} m²)</th>
                        <th class="right">Estimasi Minimum</th>
                        <th class="right">Estimasi Maksimum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rec['cost_breakdown'] ?? [] as $cb)
                        <tr>
                            <td>{{ $cb['komponen'] }}</td>
                            <td class="right">Rp {{ number_format((float) $cb['min'], 0, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $cb['max'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr style="background:#ECF2EE; font-weight:bold;">
                        <td>Total Estimasi RAB</td>
                        <td class="right">Rp {{ number_format((float) $rec['estimated_rab_min'], 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format((float) $rec['estimated_rab_max'], 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            @if (!empty($rec['plants']))
                <p style="margin: 2px 0 4px;"><strong>Daftar Tanaman Rekomendasi:</strong>
                    {{ implode(', ', array_map(fn($p) => $p['local_name'] . ' (' . $p['scientific_name'] . ')', $rec['plants'])) }}
                </p>
            @endif
        </div>
    @endforeach

    <div class="disclaimer">
        <strong>Catatan Estimasi Biaya:</strong> Seluruh angka RAB pada dokumen ini merupakan estimasi perencanaan awal berdasarkan katalog referensi Mitra Rizki (Perwali Pontianak Nomor 27 Tahun 2025 &amp; estimasi lokal). <strong>Harga akhir dapat berubah setelah survei lapangan resmi</strong> menyesuaikan kondisi tanah gambut, akses material, ukuran tanaman dewasa, serta penyesuaian desain 2D yang disepakati bersama pelanggan.
    </div>

    <div class="footer">
        Mitra Rizki — Tukang Taman Pontianak, Kalimantan Barat &middot; Platform Digital Siram Tumbuh
    </div>
</body>
</html>
