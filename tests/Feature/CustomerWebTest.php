<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerWebTest extends TestCase
{
    private function customerSession(): array
    {
        return [
            'customer_user' => [
                'id'      => 1,
                'name'    => 'Budi Santoso',
                'email'   => 'budi@example.com',
                'phone'   => '081234567890',
                'address' => 'Pontianak',
                'role'    => 'client',
            ],
            'customer_token' => 'fake-signed-token',
        ];
    }

    public function test_home_renders_tropical_themes_and_packages_from_api(): void
    {
        Http::fake([
            '*/api/promos*'       => Http::response(['data' => []], 200),
            '*/api/spk/themes*'   => Http::response(['data' => [[
                'id'               => 1,
                'theme_code'       => 'T01',
                'theme_name'       => 'Tropical Color Garden',
                'orientation'      => 'horizontal',
                'primary_function' => 'F1',
                'description'      => 'Taman tropis penuh warna dengan tanaman berbunga.',
                'min_area'         => 20,
                'max_area'         => 35,
                'cost'             => ['total_cost_min' => 390000, 'total_cost_max' => 600000],
            ]]], 200),
            '*/api/packages*'     => Http::response(['data' => []], 200),
            '*/api/testimonials*' => Http::response(['data' => []], 200),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Tropical Color Garden');
        $response->assertSee('T01');
        $response->assertSee('https://www.instagram.com/reel/Dgo8PaaSwik/?gwpx=bmgxMnZ3Yng4MHF4', false);
        $response->assertSee('https://www.instagram.com/reel/Dg7iCJFSaiZ/?knvt=MW9qNzYxbmxudTh0bQ==', false);
        $response->assertSee('https://vt.tiktok.com/ZSGxSnvQ4/', false);
        $response->assertSee('https://vt.tiktok.com/ZSGxAXjQC/', false);
        $response->assertSee('https://vt.tiktok.com/ZSGxAV1EA/', false);
        $response->assertSee('https://www.instagram.com/reel/Dgo8PaaSwik/embed/', false);
        $response->assertSee('https://www.instagram.com/reel/Dg7iCJFSaiZ/embed/', false);
        $response->assertSee('https://www.tiktok.com/player/v1/7718373259745479942?music_info=1&amp;description=1', false);
        $response->assertSee('https://www.tiktok.com/player/v1/7719507271113346325?music_info=1&amp;description=1', false);
        $response->assertSee('https://www.tiktok.com/player/v1/7719407178183904532?music_info=1&amp;description=1', false);
        $response->assertSee('https://www.instagram.com/mitra_rizki?evlk=MW44dm5zaTdyY2pxaw==', false);
        $response->assertSee('https://wa.me/62895618164691', false);
        $response->assertSee('+62 895-6181-64691');
        $response->assertSee('https://www.tiktok.com/@tukang_taman_pontianak?_r=1&amp;_t=ZS-9CJevi2vOho', false);
        $response->assertSee('images/logo-siramtumbuh.svg', false);
        $response->assertSee('images/logo-siramtumbuh-light.svg', false);
        $response->assertSee('id="portfolio-focus-modal"', false);
        $response->assertSee('data-portfolio-trigger', false);
        $response->assertSee('Lihat di Instagram');
        $response->assertSee('Tonton di TikTok');
    }

    public function test_spk_calculate_displays_ranked_tropical_theme(): void
    {
        Http::fake([
            '*/api/spk/criteria*'      => Http::response(['data' => ['criteria' => []]], 200),
            '*/api/spk/calculate-saw*' => Http::response(['data' => [
                'luas_lahan'        => 20,
                'skala_luas_c4'     => 3,
                'bidang'            => 'horizontal',
                'anggaran_maksimal' => 15000000,
                'has_eligible'      => true,
                'recommendations'   => [[
                    'rank'              => 1,
                    'theme_code'        => 'T01',
                    'theme_name'        => 'Tropical Color Garden',
                    'orientation'       => 'horizontal',
                    'description'       => 'Taman tropis penuh warna.',
                    'match_percentage'  => 96.5,
                    'estimated_rab_min' => 7800000,
                    'estimated_rab_max' => 12000000,
                    'cost_breakdown'    => [
                        ['komponen' => 'Media Tanam & Tanah', 'min' => 2000000, 'max' => 3000000],
                    ],
                    'plants'            => [
                        ['local_name' => 'Bunga kertas', 'scientific_name' => 'Bougainvillea glabra'],
                    ],
                ]],
                'filtered_out'      => [],
            ]], 200),
        ]);

        $response = $this->post('/spk/hitung', [
            'luas_m2'           => 20,
            'bidang'            => 'horizontal',
            'anggaran_maksimal' => 15000000,
            'c1'                => 5,
            'c2'                => 3,
            'c5'                => 'F1',
        ]);

        $response->assertOk();
        $response->assertSee('Tropical Color Garden');
        $response->assertSee('96.5%');
        $response->assertSee('Bunga kertas');
    }

    public function test_guest_is_redirected_from_all_protected_routes(): void
    {
        foreach (['/dashboard', '/profil', '/booking', '/proyek', '/favorit', '/notifikasi', '/chat'] as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_customer_dashboard_aggregates_projects_notifications_and_wishlists(): void
    {
        Http::fake([
            '*/api/projects*'      => Http::response(['data' => [
                ['id' => 1, 'nama_klien' => 'Budi', 'alamat' => 'Ptk', 'status' => 'Menunggu Survei', 'progress' => 0],
                ['id' => 2, 'nama_klien' => 'Budi', 'alamat' => 'Ptk', 'status' => 'Sedang Dikerjakan', 'progress' => 50],
                ['id' => 3, 'nama_klien' => 'Budi', 'alamat' => 'Ptk', 'status' => 'Selesai', 'progress' => 100],
            ]], 200),
            '*/api/notifications*' => Http::response(['data' => [
                'notifications' => [['id' => 10, 'title' => 'Desain 2D Tersedia', 'body' => 'Cek desain v1', 'is_read' => 0, 'link_url' => '/proyek/2']],
                'unread_count'  => 1,
            ]], 200),
            '*/api/wishlists*'     => Http::response(['data' => [['theme_code' => 'T01']]], 200),
        ]);

        $response = $this->withSession($this->customerSession())->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Halo, Budi Santoso');
        $response->assertSee('Desain 2D Tersedia');
        $response->assertSee('Tema Favorit (1)');
    }

    public function test_profile_update_requires_confirmation_when_changing_email(): void
    {
        $response = $this->withSession($this->customerSession())->put('/profil', [
            'name'    => 'Budi Updated',
            'email'   => 'budi.baru@example.com',
            'phone'   => '081299998888',
            'address' => 'Sungai Raya',
        ]);

        $response->assertSessionHasErrors('confirm_email_change');
    }

    public function test_profile_update_syncs_session_with_backend(): void
    {
        Http::fake([
            '*/api/auth/profile' => Http::response(['data' => ['user' => [
                'id'      => 1,
                'name'    => 'Budi Updated',
                'email'   => 'budi@example.com',
                'phone'   => '081299998888',
                'address' => 'Sungai Raya',
                'role'    => 'client',
            ]]], 200),
        ]);

        $response = $this->withSession($this->customerSession())->put('/profil', [
            'name'    => 'Budi Updated',
            'email'   => 'budi@example.com',
            'phone'   => '081299998888',
            'address' => 'Sungai Raya',
        ]);

        $response->assertRedirect('/profil');
        $this->assertSame('Budi Updated', session('customer_user.name'));
    }

    public function test_customer_cannot_view_or_request_revision_on_another_customers_project(): void
    {
        Http::fake([
            '*/api/projects/99*' => Http::response(['data' => [
                'id'          => 99,
                'nama_klien'  => 'Orang Lain',
                'klien_email' => 'other@example.com',
                'status'      => 'Menunggu Survei',
            ]], 200),
        ]);

        $this->withSession($this->customerSession())->get('/proyek/99')->assertForbidden();
        $this->withSession($this->customerSession())->post('/proyek/99/request-revision', [
            'notes' => 'Tolong geser kolam ke sudut kanan',
        ])->assertForbidden();
    }

    public function test_customer_can_request_design_revision_with_notes(): void
    {
        Http::fake([
            '*/api/projects/12'                  => Http::response(['data' => [
                'id'          => 12,
                'nama_klien'  => 'Budi Santoso',
                'klien_email' => 'budi@example.com',
                'status'      => 'Menunggu Persetujuan Desain',
            ]], 200),
            '*/api/projects/12/request-revision' => Http::response(['data' => ['version' => 1, 'status' => 'revision_requested']], 200),
        ]);

        $response = $this->withSession($this->customerSession())->post('/proyek/12/request-revision', [
            'notes' => 'Mohon tambah tanaman bunga kertas di sisi utara.',
        ]);

        $response->assertRedirect('/proyek/12');
        Http::assertSent(fn($req) => str_contains($req->url(), '/projects/12/request-revision') && $req['notes'] === 'Mohon tambah tanaman bunga kertas di sisi utara.');
    }

    public function test_wishlist_store_and_notifications_mark_read(): void
    {
        Http::fake([
            '*/api/wishlists'            => Http::response(['data' => ['theme_code' => 'T02']], 201),
            '*/api/notifications/5/read' => Http::response(['data' => ['id' => 5]], 200),
            '*/api/notifications/read-all' => Http::response(['data' => null], 200),
        ]);

        $this->withSession($this->customerSession())
            ->post('/favorit', ['theme_code' => 'T02'])
            ->assertRedirect();

        $this->withSession($this->customerSession())
            ->post('/notifikasi/5/read')
            ->assertRedirect();

        $this->withSession($this->customerSession())
            ->post('/notifikasi/read-all')
            ->assertRedirect();
    }

    public function test_authenticated_customer_can_submit_booking_using_session_email(): void
    {
        Http::fake([
            '*/api/projects' => Http::response(['data' => ['id' => 42]], 201),
        ]);

        $response = $this->withSession($this->customerSession())->post('/booking', [
            'nama_klien' => 'Budi Santoso',
            'telepon'    => '081234567890',
            'alamat'     => 'Jl. Ahmad Yani Pontianak',
            'panjang'    => 5,
            'lebar'      => 4,
            'theme_code' => 'T01',
        ]);

        $response->assertRedirect('/proyek/42');
        Http::assertSent(fn($req) => $req->hasHeader('X-API-KEY') && $req['klien_email'] === 'budi@example.com' && $req['survey']['theme_code'] === 'T01');
    }

    public function test_spk_transparency_matrix_and_rab_pdf_export(): void
    {
        Http::fake([
            '*/api/spk/criteria*'      => Http::response(['data' => ['criteria' => []]], 200),
            '*/api/spk/calculate-saw*' => Http::response(['data' => [
                'luas_lahan'         => 20,
                'skala_luas_c4'      => 3,
                'bidang'             => 'horizontal',
                'anggaran_maksimal'  => 15000000,
                'has_eligible'       => true,
                'recommendations'    => [[
                    'rank'              => 1,
                    'theme_code'        => 'T01',
                    'theme_name'        => 'Tropical Color Garden',
                    'orientation'       => 'horizontal',
                    'description'       => 'Taman tropis penuh warna.',
                    'saw_score'         => 0.96,
                    'match_percentage'  => 96.0,
                    'estimated_rab_min' => 7800000,
                    'estimated_rab_max' => 12000000,
                    'cost_breakdown'    => [
                        ['komponen' => 'Media Tanam & Tanah', 'min' => 2000000, 'max' => 3000000],
                    ],
                    'plants'            => [
                        ['local_name' => 'Bunga kertas', 'scientific_name' => 'Bougainvillea glabra'],
                    ],
                ]],
                'filtered_out'       => [],
                'calculation_detail' => [
                    'inputs'           => ['luas_m2' => 20, 'bidang' => 'horizontal', 'anggaran_maksimal' => 15000000, 'c1' => 5, 'c2' => 3, 'c4_dynamic_score' => 3, 'c5' => 'F1'],
                    'criteria'         => [
                        ['id' => 1, 'name' => 'C1', 'type' => 'benefit', 'weight' => 25, 'weight_ratio' => 0.25],
                        ['id' => 2, 'name' => 'C2', 'type' => 'cost', 'weight' => 30, 'weight_ratio' => 0.30],
                        ['id' => 4, 'name' => 'C4', 'type' => 'benefit', 'weight' => 20, 'weight_ratio' => 0.20],
                        ['id' => 5, 'name' => 'C5', 'type' => 'benefit', 'weight' => 25, 'weight_ratio' => 0.25],
                    ],
                    'max_per_criteria' => [1 => 5, 2 => 5, 4 => 5, 5 => 5],
                    'eligible_matrix'  => [[
                        'rank'              => 1,
                        'theme_code'        => 'T01',
                        'theme_name'        => 'Tropical Color Garden',
                        'raw_scores'        => [1 => 5, 2 => 5, 4 => 4, 5 => 5],
                        'normalized_scores' => [1 => 1.0, 2 => 1.0, 4 => 0.8, 5 => 1.0],
                        'weighted_scores'   => [1 => 0.25, 2 => 0.3, 4 => 0.16, 5 => 0.25],
                        'preference_score'  => 0.96,
                        'match_percentage'  => 96.0,
                    ]],
                ],
            ]], 200),
        ]);

        $calcResp = $this->post('/spk/hitung', [
            'luas_m2'           => 20,
            'bidang'            => 'horizontal',
            'anggaran_maksimal' => 15000000,
            'c1'                => 5,
            'c2'                => 3,
            'c5'                => 'F1',
        ]);
        $calcResp->assertOk();
        $calcResp->assertSee('Detail Matriks Perhitungan SPK SAW');
        $calcResp->assertSee('0.9600');

        $pdfResp = $this->post('/spk/export-pdf');
        $pdfResp->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfResp->getContent());
    }

    public function test_theme_comparison_enforces_max_three_themes(): void
    {
        $makeTheme = fn($code, $name) => [
            'id' => 1, 'theme_code' => $code, 'theme_name' => $name, 'orientation' => 'horizontal',
            'primary_function' => 'F1', 'description' => 'Desc', 'min_area' => 10, 'max_area' => 20,
            'profile' => ['c1_score' => 5, 'c2_score' => 3, 'c4_reference' => 4, 'c5_function' => 'F1'],
            'cost' => ['soil_cost_min' => 100000, 'soil_cost_max' => 150000, 'plant_cost_min' => 100000, 'plant_cost_max' => 150000, 'hardscape_cost_min' => 100000, 'hardscape_cost_max' => 150000, 'labor_cost_min' => 70000, 'labor_cost_max' => 100000, 'total_cost_min' => 370000, 'total_cost_max' => 550000],
            'plants' => [],
        ];

        Http::fake([
            '*/api/spk/themes*' => Http::response(['data' => [
                $makeTheme('T01', 'Theme One'),
                $makeTheme('T02', 'Theme Two'),
                $makeTheme('T03', 'Theme Three'),
                $makeTheme('T04', 'Theme Four'),
            ]], 200),
        ]);

        $response = $this->get('/tema/bandingkan?codes=T01,T02,T03,T04');
        $response->assertOk();
        $response->assertSee('maksimal 3 tema');
        $response->assertSee('Theme One');
        $response->assertSee('Theme Three');
    }

    public function test_theme_detail_displays_enriched_plant_information(): void
    {
        Http::fake([
            '*/api/spk/themes/T01*' => Http::response(['data' => [
                'id' => 1, 'theme_code' => 'T01', 'theme_name' => 'Tropical Color Garden',
                'orientation' => 'horizontal', 'primary_function' => 'F1', 'description' => 'Desc',
                'min_area' => 20, 'max_area' => 35, 'maintenance_schedule' => [],
                'cost' => ['soil_cost_min' => 100000, 'soil_cost_max' => 150000, 'plant_cost_min' => 100000, 'plant_cost_max' => 160000, 'hardscape_cost_min' => 120000, 'hardscape_cost_max' => 180000, 'labor_cost_min' => 70000, 'labor_cost_max' => 110000, 'total_cost_min' => 390000, 'total_cost_max' => 600000],
                'plants' => [[
                    'local_name'            => 'Bunga kertas',
                    'scientific_name'       => 'Bougainvillea glabra',
                    'description'           => 'Semak berbunga cerah',
                    'light_need'            => 'Matahari penuh (6-8 jam/hari)',
                    'water_need'            => 'Rendah - sedang',
                    'maintenance_level'     => 'Sedang',
                    'estimated_price'       => 45000,
                    'growth_character'      => 'Semak berkayu merambat',
                    'pontianak_suitability' => 'Tahan panas Pontianak',
                    'planting_treatment'    => 'Hindari genangan',
                ]],
            ]], 200),
        ]);

        $response = $this->get('/tema/T01');
        $response->assertOk();
        $response->assertSee('Matahari penuh (6-8 jam/hari)');
        $response->assertSee('Tahan panas Pontianak');
        $response->assertSee('45.000');
    }

    public function test_payment_history_and_invoice_pdf_download(): void
    {
        Http::fake([
            '*/api/payments/7*' => Http::response(['data' => [
                'payment'           => ['id' => 7, 'project_id' => 12, 'invoice_number' => 'INV-MR-202612-P12-ABCDE', 'order_id' => 'MR-12-999', 'amount' => 1500000, 'method' => 'qris', 'status' => 'paid', 'paid_at' => '2026-12-16 10:00:00'],
                'project'           => ['id' => 12, 'nama_klien' => 'Budi Santoso', 'klien_email' => 'budi@example.com', 'telepon' => '0812', 'alamat' => 'Pontianak'],
                'rab_items'         => [['nama' => 'Rumput', 'qty' => 20, 'satuan' => 'm2', 'harga' => 75000]],
                'project_payments'  => [['invoice_number' => 'INV-MR-202612-P12-ABCDE', 'method' => 'qris', 'status' => 'paid', 'paid_at' => '2026-12-16 10:00:00', 'amount' => 1500000]],
                'total_rab'         => 1500000,
                'total_paid'        => 1500000,
                'remaining_balance' => 0,
            ]], 200),
            '*/api/payments*'   => Http::response(['data' => [[
                'id' => 7, 'project_id' => 12, 'nama_klien' => 'Budi Santoso', 'invoice_number' => 'INV-MR-202612-P12-ABCDE',
                'order_id' => 'MR-12-999', 'amount' => 1500000, 'method' => 'qris', 'status' => 'paid', 'paid_at' => '2026-12-16 10:00:00',
            ]]], 200),
        ]);

        $listResp = $this->withSession($this->customerSession())->get('/pembayaran');
        $listResp->assertOk();
        $listResp->assertSee('INV-MR-202612-P12-ABCDE');

        $pdfResp = $this->withSession($this->customerSession())->get('/pembayaran/7/invoice');
        $pdfResp->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfResp->getContent());
    }

    public function test_customer_cannot_download_another_customers_invoice(): void
    {
        Http::fake([
            '*/api/payments/8*' => Http::response(['data' => [
                'payment' => ['id' => 8, 'project_id' => 99, 'invoice_number' => 'INV-OTHER'],
                'project' => ['id' => 99, 'nama_klien' => 'Orang Lain', 'klien_email' => 'other@example.com'],
            ]], 200),
        ]);

        $this->withSession($this->customerSession())->get('/pembayaran/8/invoice')->assertForbidden();
    }

    public function test_chat_ajax_send_and_xss_payload_is_escaped(): void
    {
        Http::fake([
            '*/api/projects*'              => Http::response(['data' => []], 200),
            '*/api/chat/mark-customer-read*' => Http::response(['status' => 'success'], 200),
            '*/api/chat/send*'             => Http::response(['status' => 'success', 'id' => 101], 201),
            '*/api/chat*'                  => Http::response([[
                'id'            => 100,
                'sender_role'   => 'admin',
                'message'       => '<script>alert("xss")</script>Halo',
                'is_read'       => 0,
                'created_at'    => '2026-12-16 14:00:00',
            ]], 200),
        ]);

        $page = $this->withSession($this->customerSession())->get('/chat');
        $page->assertOk();
        $page->assertDontSee('<script>alert("xss")</script>', false);
        $page->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;Halo', false);

        $ajax = $this->withSession($this->customerSession())
            ->postJson('/chat/send', ['message' => 'Halo Admin Mitra Rizki']);
        $ajax->assertCreated()->assertJson(['ok' => true]);
    }

    public function test_home_public_cache_prevents_redundant_api_calls(): void
    {
        \Illuminate\Support\Facades\Cache::flush();

        Http::fake([
            '*/api/promos*'     => Http::response(['data' => []], 200),
            '*/api/spk/themes*' => Http::response(['data' => []], 200),
            '*/api/packages*'   => Http::response(['data' => []], 200),
        ]);

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        Http::assertSentCount(3);
    }

    public function test_login_endpoint_is_rate_limited(): void
    {
        Http::fake([
            '*/api/auth/login*' => Http::response(['success' => false, 'message' => 'Salah'], 401),
        ]);

        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => 'rate@example.com', 'password' => 'wrongpass']);
        }

        $this->post('/login', ['email' => 'rate@example.com', 'password' => 'wrongpass'])
            ->assertStatus(429);
    }

    public function test_google_login_exchanges_id_token_and_authenticates_customer(): void
    {
        config()->set('siram.google_client_id', 'test-google-client-id.apps.googleusercontent.com');

        Http::fake([
            '*/api/auth/google*' => Http::response(['data' => [
                'user'  => [
                    'id'    => 7,
                    'name'  => 'Rina Pontianak',
                    'email' => 'rina@gmail.com',
                    'role'  => 'client',
                ],
                'token' => 'signed-google-token',
            ]], 200),
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('test-google-client-id.apps.googleusercontent.com')
            ->assertSee('https://accounts.google.com/gsi/client', false);

        $response = $this->post('/login/google', [
            'credential' => 'fake-google-id-token-jwt',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertSame('rina@gmail.com', session('customer_user.email'));
        $this->assertSame('signed-google-token', session('customer_token'));
        Http::assertSent(fn($req) => str_contains($req->url(), '/auth/google') && $req['id_token'] === 'fake-google-id-token-jwt');
    }

    public function test_google_login_rejects_invalid_token_from_backend(): void
    {
        config()->set('siram.google_client_id', 'test-google-client-id.apps.googleusercontent.com');

        Http::fake([
            '*/api/auth/google*' => Http::response([
                'success' => false,
                'message' => 'Google ID Token tidak valid',
            ], 401),
        ]);

        $this->post('/login/google', ['credential' => 'bad-token'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertNull(session('customer_token'));
    }

    public function test_media_url_remaps_dead_unsplash_seed_images(): void
    {
        $client = app(\App\Services\SiramApiClient::class);

        $this->assertSame(
            'https://images.unsplash.com/photo-1558904541-efa843a96f01?q=80&w=600&auto=format&fit=crop',
            $client->mediaUrl('https://images.unsplash.com/photo-1558904541-efa843a96f0f?q=80&w=600&auto=format&fit=crop')
        );
        $this->assertSame(
            'https://images.unsplash.com/photo-1598902108854-10e335adac99?q=80&w=1000&auto=format&fit=crop',
            $client->mediaUrl('https://images.unsplash.com/photo-1507484467459-0c84bc222237?q=80&w=1000&auto=format&fit=crop')
        );
    }

    public function test_catalog_sorting_orders_packages_by_price_ascending(): void
    {
        Http::fake([
            '*/api/spk/themes*' => Http::response(['data' => []], 200),
            '*/api/packages*'   => Http::response(['data' => [
                ['id' => 1, 'name' => 'Paket Premium', 'price' => 9500000, 'description' => 'Lengkap'],
                ['id' => 2, 'name' => 'Paket Hemat', 'price' => 2500000, 'description' => 'Ringkas'],
            ]], 200),
            '*/api/catalog*'    => Http::response(['data' => []], 200),
        ]);

        $response = $this->get('/layanan?sort=price_asc');
        $response->assertOk();
        $response->assertSeeInOrder(['Paket Hemat', 'Paket Premium']);
    }

    public function test_spk_wizard_and_saved_quotation_banner_render_cleanly(): void
    {
        Http::fake([
            '*/api/spk/criteria*' => Http::response(['data' => ['criteria' => []]], 200),
        ]);

        $savedResult = [
            'luas_lahan'      => 24,
            'recommendations' => [[
                'rank'             => 1,
                'theme_code'       => 'T02',
                'theme_name'       => 'Tropical Zen Courtyard',
                'match_percentage' => 94.2,
            ]],
        ];

        $response = $this->withSession(['last_spk_result' => $savedResult])->get('/spk');
        $response->assertOk();
        $response->assertSee('Langkah 1 dari 4');
        $response->assertSee('Estimasi Terakhir Tersimpan (Saved Quotation)');
        $response->assertSee('Tropical Zen Courtyard');
    }

    public function test_notifications_group_unread_and_read_items_separately(): void
    {
        Http::fake([
            '*/api/notifications*' => Http::response(['data' => [
                'notifications' => [
                    ['id' => 1, 'title' => 'Jadwal Survei Ditetapkan', 'body' => 'Besok jam 09:00', 'is_read' => 0, 'created_at' => '2026-12-16 09:00:00'],
                    ['id' => 2, 'title' => 'Booking Diterima', 'body' => 'Pesanan masuk', 'is_read' => 1, 'created_at' => '2026-12-15 10:00:00'],
                ],
                'unread_count' => 1,
            ]], 200),
        ]);

        $response = $this->withSession($this->customerSession())->get('/notifikasi');
        $response->assertOk();
        $response->assertSee('Belum Dibaca (1)');
        $response->assertSee('Riwayat Terbaca (1)');
        $response->assertSeeInOrder(['Jadwal Survei Ditetapkan', 'Booking Diterima']);
    }
}
