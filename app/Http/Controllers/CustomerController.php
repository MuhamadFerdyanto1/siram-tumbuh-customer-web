<?php

namespace App\Http\Controllers;

use App\Services\SiramApiClient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CustomerController extends Controller
{
    public function __construct(private SiramApiClient $api) {}

    public function dashboard()
    {
        $user  = session('customer_user');
        $email = strtolower(trim((string) ($user['email'] ?? '')));

        $projectsRes  = $this->api->get('projects', ['email' => $email]);
        $notifsRes    = $this->api->get('notifications');
        $wishlistsRes = $this->api->get('wishlists');

        $projects  = is_array($projectsRes['data']) ? array_reverse($projectsRes['data']) : [];
        $notifs    = is_array($notifsRes['data']['notifications'] ?? null) ? $notifsRes['data']['notifications'] : [];
        $unread    = (int) ($notifsRes['data']['unread_count'] ?? 0);
        $wishlists = is_array($wishlistsRes['data']) ? $wishlistsRes['data'] : [];

        $totalProjects   = count($projects);
        $completedCount  = 0;
        $waitingBooking  = 0;
        $activeCount     = 0;
        $paidCount       = 0;
        $verifyingPay    = 0;
        $unpaidCount     = 0;

        foreach ($projects as $p) {
            $status = strtolower(trim((string) ($p['status'] ?? '')));
            if (str_contains($status, 'selesai')) {
                $completedCount++;
            } elseif (str_contains($status, 'menunggu survei') || $status === 'pending' || $status === '') {
                $waitingBooking++;
            } else {
                $activeCount++;
            }

            if (str_contains($status, 'lunas') || str_contains($status, 'selesai')) {
                $paidCount++;
            } elseif (str_contains($status, 'verifikasi')) {
                $verifyingPay++;
            } else {
                $unpaidCount++;
            }
        }

        $recommendedThemes = Cache::get('siram_pub_themes');
        if (!is_array($recommendedThemes) || !($recommendedThemes['ok'] ?? false)) {
            $recommendedThemes = $this->api->get('spk/themes');
            if ($recommendedThemes['ok']) {
                Cache::put('siram_pub_themes', $recommendedThemes, 120);
            }
        }

        return view('customer.dashboard', [
            'user'              => $user,
            'projects'          => array_slice($projects, 0, 5),
            'activeProject'     => collect($projects)->first(fn($p) => !str_contains(strtolower((string) ($p['status'] ?? '')), 'selesai')),
            'notifications'     => array_slice($notifs, 0, 5),
            'unreadCount'       => $unread,
            'wishlistCount'     => count($wishlists),
            'recommendedThemes' => is_array($recommendedThemes['data'] ?? null) ? array_slice($recommendedThemes['data'], 0, 3) : [],
            'savedQuotation'    => session('last_spk_result'),
            'stats'             => [
                'total'         => $totalProjects,
                'active'        => $activeCount,
                'completed'     => $completedCount,
                'waiting'       => $waitingBooking,
                'paid'          => $paidCount,
                'verifying_pay' => $verifyingPay,
                'unpaid'        => $unpaidCount,
            ],
            'apiError'          => $projectsRes['ok'] ? null : ($projectsRes['message'] ?: null),
            'api'               => $this->api,
        ]);
    }

    public function createBooking(Request $request)
    {
        $user = session('customer_user');
        $themesRes   = $this->api->get('spk/themes');
        $packagesRes = $this->api->get('packages');

        $themes   = is_array($themesRes['data']) ? $themesRes['data'] : [];
        $packages = is_array($packagesRes['data']) ? $packagesRes['data'] : [];

        return view('customer.booking', [
            'user'              => $user,
            'themes'            => $themes,
            'packages'          => $packages,
            'selectedThemeCode' => strtoupper(trim((string) $request->query('theme_code', ''))),
            'selectedPackageId' => $request->query('package_id'),
            'selectedArea'      => $request->query('luas'),
        ]);
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'nama_klien'   => ['required', 'string', 'max:120'],
            'telepon'      => ['required', 'string', 'max:25'],
            'alamat'       => ['required', 'string', 'max:300'],
            'panjang'      => ['required', 'numeric', 'min:0.5', 'max:500'],
            'lebar'        => ['required', 'numeric', 'min:0.5', 'max:500'],
            'theme_code'   => ['nullable', 'string', 'max:20'],
            'package_name' => ['nullable', 'string', 'max:150'],
            'catatan'      => ['nullable', 'string', 'max:500'],
            'foto_lokasi'  => ['nullable', 'image', 'max:5120'],
        ], [
            'nama_klien.required' => 'Nama pemesan wajib diisi.',
            'telepon.required'    => 'Nomor telepon/WhatsApp wajib diisi.',
            'alamat.required'     => 'Alamat lokasi pengerjaan wajib diisi.',
            'panjang.required'    => 'Estimasi panjang lahan wajib diisi.',
            'lebar.required'      => 'Estimasi lebar lahan wajib diisi.',
        ]);

        $user = session('customer_user');
        $luas = round((float) $validated['panjang'] * (float) $validated['lebar'], 2);

        $survey = [
            'p'                => (float) $validated['panjang'],
            'l'                => (float) $validated['lebar'],
            'luas_m2'          => $luas,
            'theme_code'       => ($validated['theme_code'] ?? '') !== '' ? $validated['theme_code'] : null,
            'package_name'     => ($validated['package_name'] ?? '') !== '' ? $validated['package_name'] : null,
            'catatan'          => ($validated['catatan'] ?? '') !== '' ? $validated['catatan'] : null,
            'desain_2d_status' => 'pending',
        ];

        $payload = [
            'nama_klien'  => trim($validated['nama_klien']),
            'klien_email' => strtolower(trim((string) ($user['email'] ?? ''))),
            'telepon'     => trim($validated['telepon']),
            'alamat'      => trim($validated['alamat']),
            'status'      => 'Menunggu Survei',
            'progress'    => 0,
            'survey'      => $survey,
            'timeline'    => [],
            'rabItems'    => [],
        ];

        $created = $this->api->post('projects', $payload);
        if (!$created['ok'] || empty($created['data']['id'])) {
            return back()
                ->withInput()
                ->with('error', $created['message'] ?: 'Gagal membuat pesanan proyek.');
        }

        $projectId = $created['data']['id'];
        if ($request->hasFile('foto_lokasi')) {
            $this->api->upload("projects/{$projectId}/upload-location-photo", 'foto', $request->file('foto_lokasi'));
        }

        $this->forgetUnreadCache();

        return redirect()->route('projects.show', $projectId)
            ->with('success', 'Pesanan survei taman berhasil dikirim! Tim Mitra Rizki akan segera menghubungi Anda.');
    }

    public function projects()
    {
        $user  = session('customer_user');
        $email = strtolower(trim((string) ($user['email'] ?? '')));

        $res = $this->api->get('projects', ['email' => $email]);

        return view('customer.projects.index', [
            'projects' => is_array($res['data']) ? array_reverse($res['data']) : [],
            'apiError' => $res['ok'] ? null : ($res['message'] ?: 'Gagal memuat daftar proyek.'),
            'api'      => $this->api,
        ]);
    }

    public function projectDetail(int $id)
    {
        $project      = $this->findOwnedProject($id);
        $progressRes  = $this->api->get("projects/{$id}/progress");
        $revisionsRes = $this->api->get("projects/{$id}/design-revisions");

        $rabItems = $this->decodeJsonField($project['rabItems'] ?? []);
        $survey   = $this->decodeJsonField($project['survey'] ?? []);
        $timeline = $this->decodeJsonField($project['timeline'] ?? []);

        $totalRab = 0;
        foreach ($rabItems as $item) {
            $totalRab += ((float) ($item['qty'] ?? 0)) * ((float) ($item['harga'] ?? 0));
        }

        return view('customer.projects.show', [
            'project'         => $project,
            'rabItems'        => $rabItems,
            'totalRab'        => $totalRab,
            'survey'          => $survey,
            'timeline'        => $timeline,
            'revisions'       => is_array($revisionsRes['data']['revisions'] ?? null) ? $revisionsRes['data']['revisions'] : [],
            'statusLogs'      => is_array($revisionsRes['data']['status_logs'] ?? null) ? $revisionsRes['data']['status_logs'] : [],
            'progressUpdates' => is_array($progressRes['data']) ? $progressRes['data'] : [],
            'api'             => $this->api,
        ]);
    }

    public function approveDesign(int $id)
    {
        $this->findOwnedProject($id);
        $res = $this->api->post("projects/{$id}/approve-design");
        $this->forgetUnreadCache();

        return redirect()->route('projects.show', $id)
            ->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Desain 2D telah Anda setujui.' : ($res['message'] ?: 'Gagal menyetujui desain.'));
    }

    public function requestDesignRevision(Request $request, int $id)
    {
        $this->findOwnedProject($id);
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'notes.required' => 'Catatan revisi desain wajib diisi.',
            'notes.min'      => 'Jelaskan revisi yang diinginkan minimal 5 karakter.',
        ]);

        $res = $this->api->post("projects/{$id}/request-revision", [
            'notes' => trim($validated['notes']),
        ]);
        $this->forgetUnreadCache();

        return redirect()->route('projects.show', $id)
            ->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Permintaan revisi desain telah dikirim ke tim Mitra Rizki.' : ($res['message'] ?: 'Gagal mengirim permintaan revisi.'));
    }

    public function uploadLocationPhoto(Request $request, int $id)
    {
        $this->findOwnedProject($id);
        $request->validate([
            'foto' => ['required', 'image', 'max:5120'],
        ], [
            'foto.required' => 'Pilih foto lokasi terlebih dahulu.',
            'foto.image'    => 'File harus berupa gambar (JPG/PNG/WebP).',
            'foto.max'      => 'Ukuran foto maksimal 5 MB.',
        ]);

        $res = $this->api->upload("projects/{$id}/upload-location-photo", 'foto', $request->file('foto'));

        return redirect()->route('projects.show', $id)
            ->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Foto lokasi berhasil diunggah.' : ($res['message'] ?: 'Gagal mengunggah foto lokasi.'));
    }

    public function uploadPaymentProof(Request $request, int $id)
    {
        $this->findOwnedProject($id);
        $request->validate([
            'bukti' => ['required', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'bukti.required' => 'Pilih file bukti transfer terlebih dahulu.',
            'bukti.mimes'    => 'Format file harus JPG, PNG, WebP, atau PDF.',
        ]);

        $res = $this->api->upload("projects/{$id}/upload-payment", 'bukti', $request->file('bukti'));
        $this->forgetUnreadCache();

        return redirect()->route('projects.show', $id)
            ->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Bukti pembayaran diunggah dan menunggu verifikasi admin.' : ($res['message'] ?: 'Gagal mengunggah bukti pembayaran.'));
    }

    public function payMidtrans(int $id)
    {
        $this->findOwnedProject($id);
        $res = $this->api->post("projects/{$id}/pay");

        if (!$res['ok'] || empty($res['data']['redirect_url'])) {
            return redirect()->route('projects.show', $id)
                ->with('error', $res['message'] ?: 'Gagal membuat transaksi Midtrans. Pastikan RAB proyek sudah tersedia.');
        }

        return redirect()->away($res['data']['redirect_url']);
    }

    // --- Riwayat Pembayaran & Invoice PDF ---

    public function payments()
    {
        $user  = session('customer_user');
        $email = strtolower(trim((string) ($user['email'] ?? '')));

        $res = $this->api->get('payments', ['email' => $email]);

        return view('customer.payments', [
            'payments' => is_array($res['data']) ? $res['data'] : [],
            'apiError' => $res['ok'] ? null : ($res['message'] ?: null),
            'api'      => $this->api,
        ]);
    }

    public function downloadInvoice(int $id)
    {
        $res = $this->api->get("payments/{$id}");
        if (!$res['ok'] || !is_array($res['data']) || empty($res['data']['payment'])) {
            abort($res['status'] === 403 ? 403 : 404, 'Invoice tidak ditemukan.');
        }

        $project      = $res['data']['project'] ?? [];
        $userEmail    = strtolower(trim((string) (session('customer_user.email') ?? '')));
        $projectEmail = strtolower(trim((string) ($project['klien_email'] ?? '')));

        if ($userEmail === '' || $projectEmail !== $userEmail) {
            abort(403, 'Anda tidak memiliki akses ke invoice ini.');
        }

        $payment = $res['data']['payment'];
        $pdf = Pdf::loadView('customer.invoice_pdf', [
            'payment'          => $payment,
            'project'          => $project,
            'rabItems'         => $res['data']['rab_items'] ?? [],
            'projectPayments'  => $res['data']['project_payments'] ?? [],
            'totalRab'         => (float) ($res['data']['total_rab'] ?? 0),
            'totalPaid'        => (float) ($res['data']['total_paid'] ?? 0),
            'remainingBalance' => (float) ($res['data']['remaining_balance'] ?? 0),
            'printedAt'        => now()->format('d M Y H:i') . ' WIB',
        ])->setPaper('a4', 'portrait');

        $invoiceNo = preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($payment['invoice_number'] ?? ('INV-' . $id)));
        return $pdf->download($invoiceNo . '.pdf');
    }

    // --- Wishlist Tema Favorit ---

    public function wishlists()
    {
        $res = $this->api->get('wishlists');

        return view('customer.wishlists', [
            'themes'   => is_array($res['data']) ? $res['data'] : [],
            'apiError' => $res['ok'] ? null : ($res['message'] ?: null),
            'api'      => $this->api,
        ]);
    }

    public function storeWishlist(Request $request)
    {
        $validated = $request->validate([
            'theme_code' => ['required', 'string', 'max:20'],
        ]);

        $res = $this->api->post('wishlists', [
            'theme_code' => strtoupper(trim($validated['theme_code'])),
        ]);

        return back()->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Tema disimpan ke daftar favorit Anda.' : ($res['message'] ?: 'Gagal menyimpan tema favorit.'));
    }

    public function destroyWishlist(string $themeCode)
    {
        $res = $this->api->delete('wishlists/' . urlencode(strtoupper(trim($themeCode))));

        return back()->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Tema dihapus dari daftar favorit.' : ($res['message'] ?: 'Gagal menghapus tema favorit.'));
    }

    // --- Notification Center ---

    public function notifications(Request $request)
    {
        $filter = $request->query('filter', 'all') === 'unread' ? 'unread' : 'all';
        $res    = $this->api->get('notifications', $filter === 'unread' ? ['unread' => 1] : []);

        return view('customer.notifications', [
            'notifications' => is_array($res['data']['notifications'] ?? null) ? $res['data']['notifications'] : [],
            'unreadCount'   => (int) ($res['data']['unread_count'] ?? 0),
            'filter'        => $filter,
            'apiError'      => $res['ok'] ? null : ($res['message'] ?: null),
        ]);
    }

    public function markNotificationRead(int $id)
    {
        $res = $this->api->post("notifications/{$id}/read");
        $this->forgetUnreadCache();

        return back()->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Notifikasi ditandai sudah dibaca.' : ($res['message'] ?: 'Gagal memperbarui notifikasi.'));
    }

    public function markAllNotificationsRead()
    {
        $res = $this->api->post('notifications/read-all');
        $this->forgetUnreadCache();

        return back()->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Semua notifikasi ditandai sudah dibaca.' : ($res['message'] ?: 'Gagal memperbarui notifikasi.'));
    }

    // --- Chat Konsultasi ---

    public function chat(Request $request)
    {
        $user      = session('customer_user');
        $email     = strtolower(trim((string) ($user['email'] ?? '')));
        $name      = trim((string) ($user['name'] ?? 'Pelanggan'));
        $projectId = $request->query('project_id');

        $projectsRes = $this->api->get('projects', ['email' => $email]);
        $messagesRes = $this->api->get('chat', array_filter([
            'customer_name' => $name,
            'project_id'    => $projectId,
        ]));

        // Mark admin replies read when customer opens chat thread
        $this->api->post('chat/mark-customer-read', array_filter([
            'customer_name' => $name,
            'project_id'    => $projectId,
        ]));

        return view('customer.chat', [
            'user'      => $user,
            'projects'  => is_array($projectsRes['data']) ? $projectsRes['data'] : [],
            'projectId' => $projectId,
            'messages'  => is_array($messagesRes['data']) ? $messagesRes['data'] : [],
            'apiError'  => $messagesRes['ok'] ? null : ($messagesRes['message'] ?: null),
        ]);
    }

    public function pollChat(Request $request)
    {
        $user = session('customer_user');
        $res = $this->api->get('chat', array_filter([
            'customer_name' => trim((string) ($user['name'] ?? 'Pelanggan')),
            'project_id'    => $request->query('project_id'),
        ]));

        return response()->json([
            'ok'       => $res['ok'],
            'messages' => is_array($res['data']) ? $res['data'] : [],
        ]);
    }

    public function sendChat(Request $request)
    {
        $validated = $request->validate([
            'message'    => ['required', 'string', 'max:1000'],
            'project_id' => ['nullable', 'integer'],
        ], [
            'message.required' => 'Pesan tidak boleh kosong.',
        ]);

        $user = session('customer_user');
        $res = $this->api->post('chat/send', [
            'project_id'    => !empty($validated['project_id']) ? (int) $validated['project_id'] : null,
            'customer_name' => trim((string) ($user['name'] ?? 'Pelanggan')),
            'sender_role'   => 'customer',
            'message'       => trim($validated['message']),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => $res['ok'], 'message' => $res['message']], $res['ok'] ? 201 : 400);
        }

        return redirect()->route('chat.index', array_filter(['project_id' => $validated['project_id'] ?? null]))
            ->with($res['ok'] ? 'success' : 'error', $res['ok'] ? 'Pesan terkirim.' : ($res['message'] ?: 'Gagal mengirim pesan.'));
    }

    private function findOwnedProject(int $id): array
    {
        $res = $this->api->get("projects/{$id}");
        if (!$res['ok'] || !is_array($res['data'])) {
            abort(404, 'Proyek tidak ditemukan.');
        }

        $userEmail    = strtolower(trim((string) (session('customer_user.email') ?? '')));
        $projectEmail = strtolower(trim((string) ($res['data']['klien_email'] ?? '')));

        if ($userEmail === '' || $projectEmail !== $userEmail) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }

        return $res['data'];
    }

    private function decodeJsonField($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    }

    private function forgetUnreadCache(): void
    {
        $uid = session('customer_user.id');
        if ($uid) {
            Cache::forget('customer_unread_notif_' . $uid);
        }
    }
}
