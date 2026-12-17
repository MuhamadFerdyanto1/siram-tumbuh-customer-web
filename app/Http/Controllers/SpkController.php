<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function __construct(private SiramApiClient $api) {}

    public function index()
    {
        $criteria = $this->api->get('spk/criteria');

        return view('spk.index', [
            'criteria'       => is_array($criteria['data']['criteria'] ?? null) ? $criteria['data']['criteria'] : [],
            'result'         => null,
            'savedQuotation' => session('last_spk_result'),
            'input'          => [
                'luas_m2'           => 20,
                'bidang'            => 'horizontal',
                'anggaran_maksimal' => 15000000,
                'c1'                => 4,
                'c2'                => 3,
                'c5'                => 'F1',
            ],
            'apiError'       => $criteria['ok'] ? null : ($criteria['message'] ?: null),
            'api'            => $this->api,
        ]);
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'luas_m2'           => ['required', 'numeric', 'min:1', 'max:5000'],
            'bidang'            => ['required', 'in:horizontal,vertikal'],
            'anggaran_maksimal' => ['required', 'numeric', 'min:500000'],
            'c1'                => ['required', 'integer', 'between:1,5'],
            'c2'                => ['required', 'integer', 'between:1,5'],
            'c5'                => ['required', 'in:F1,F2,F3,F4,F5'],
        ], [
            'luas_m2.required'           => 'Luas lahan wajib diisi.',
            'luas_m2.min'                => 'Luas lahan minimal 1 m².',
            'anggaran_maksimal.required' => 'Anggaran maksimal wajib diisi.',
            'anggaran_maksimal.min'      => 'Anggaran minimal Rp 500.000.',
        ]);

        $payload = [
            'luas_m2'           => (float) $validated['luas_m2'],
            'bidang'            => $validated['bidang'],
            'anggaran_maksimal' => (float) $validated['anggaran_maksimal'],
            'preferences'       => [
                1 => (int) $validated['c1'],
                2 => (int) $validated['c2'],
                5 => $validated['c5'],
            ],
        ];

        $calc     = $this->api->post('spk/calculate-saw', $payload);
        $criteria = $this->api->get('spk/criteria');

        if ($calc['ok'] && is_array($calc['data'])) {
            session([
                'last_spk_result' => $calc['data'],
                'last_spk_input'  => $validated,
            ]);
        }

        return view('spk.index', [
            'criteria'       => is_array($criteria['data']['criteria'] ?? null) ? $criteria['data']['criteria'] : [],
            'result'         => $calc['ok'] ? $calc['data'] : null,
            'savedQuotation' => session('last_spk_result'),
            'input'          => $validated,
            'apiError'       => $calc['ok'] ? null : ($calc['message'] ?: 'Gagal menghitung rekomendasi SPK SAW.'),
            'api'            => $this->api,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $result = session('last_spk_result');
        $input  = session('last_spk_input');

        if (empty($result) || !is_array($result)) {
            return redirect()->route('spk.index')
                ->with('error', 'Silakan lakukan simulasi SPK SAW terlebih dahulu sebelum mengunduh PDF.');
        }

        $customer = session('customer_user', []);
        $customerName = trim((string) ($request->input('customer_name') ?: ($customer['name'] ?? 'Calon Pelanggan Mitra Rizki')));

        $pdf = Pdf::loadView('spk.pdf', [
            'result'       => $result,
            'input'        => $input ?? [],
            'customer'     => [
                'name'    => $customerName,
                'email'   => $customer['email'] ?? '-',
                'phone'   => $customer['phone'] ?? '-',
                'address' => $customer['address'] ?? 'Pontianak / Sekitarnya',
            ],
            'generatedAt'  => now()->format('d M Y H:i') . ' WIB',
        ])->setPaper('a4', 'portrait');

        $filename = 'Estimasi-RAB-SPK-Siram-Tumbuh-' . now()->format('Ymd-His') . '.pdf';
        return $pdf->download($filename);
    }
}
