<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
use App\Services\Security\HtmlSanitizerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_unauthenticated_users_cannot_access_any_protected_url_directly(): void
    {
        $protectedUrls = [
            '/dashboard',
            '/surat/katalog',
            '/surat/buat/1',
            '/surat/preview-nomor/1',
            '/arsip',
            '/admin/instansi',
            '/admin/pegawai',
            '/admin/template',
        ];

        foreach ($protectedUrls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_logout_revokes_access_and_sets_no_cache_and_security_headers(): void
    {
        $pegawai = User::query()->where('role', 'pegawai')->firstOrFail();

        $dashboardResponse = $this->actingAs($pegawai)->get('/dashboard');
        $dashboardResponse->assertOk();
        $dashboardResponse->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $dashboardResponse->assertHeader('X-Content-Type-Options', 'nosniff');
        $dashboardResponse->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString('no-store', (string) $dashboardResponse->headers->get('Cache-Control'));
        $this->assertStringContainsString("object-src 'none'", (string) $dashboardResponse->headers->get('Content-Security-Policy'));

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/arsip')->assertRedirect(route('login'));
        $this->get('/surat/katalog')->assertRedirect(route('login'));
    }

    public function test_login_rate_limiter_blocks_brute_force_attempts(): void
    {
        RateLimiter::clear('admin@instansi.local|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin@instansi.local',
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => 'admin@instansi.local',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            (string) session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_deactivated_pegawai_is_immediately_logged_out_and_blocked(): void
    {
        $user = User::query()->where('role', 'pegawai')->firstOrFail();
        $user->pegawai->update(['status_aktif' => false]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'pegawai@instansi.local',
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_html_sanitizer_strips_xss_vectors_and_preserves_safe_letter_markup(): void
    {
        $sanitizer = app(HtmlSanitizerService::class);
        $dirty = '<script>alert(1)</script><iframe src="https://evil.test"></iframe><p onclick="steal()" style="text-align: justify; background: url(javascript:alert(2));">Isi <strong>resmi</strong></p><table class="surat-identitas-table"><tr><td style="width: 28%;">Nama</td></tr></table>';

        $clean = $sanitizer->sanitize($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('text-align: justify', $clean);
        $this->assertStringContainsString('<strong>resmi</strong>', $clean);
        $this->assertStringContainsString('surat-identitas-table', $clean);
    }

    public function test_pegawai_cannot_delete_approved_letter_or_probe_inactive_template(): void
    {
        $pegawaiUser = User::query()->where('role', 'pegawai')->firstOrFail();
        $adminUser = User::query()->where('role', 'admin')->firstOrFail();
        $template = TemplateSurat::query()->where('nama_template', 'Surat Keterangan Aktif Bekerja')->firstOrFail();

        $this->actingAs($pegawaiUser)->post(route('surat.store', $template), [
            'tanggal_surat' => '2026-12-22',
            'ukuran_kertas' => 'A4',
            'aksi_export' => 'simpan',
            'data' => [
                'nama' => 'Budi Santoso, S.H., M.H.',
                'nip' => '198503122010121001',
                'pangkat_golongan' => 'Penata Tingkat I (III/d)',
                'jabatan' => 'Perancang Peraturan',
                'unit_kerja' => 'Divisi P3H',
                'status_kepegawaian' => 'Pegawai Negeri Sipil (PNS)',
                'terhitung_mulai' => '2010-12-01',
                'keperluan' => 'Administrasi',
            ],
        ]);

        $riwayat = RiwayatSurat::query()->firstOrFail();

        $this->actingAs($adminUser)->post(route('admin.persetujuan.approve', $riwayat))->assertRedirect();
        $riwayat->refresh();

        $this->actingAs($pegawaiUser)->delete(route('arsip.destroy', $riwayat))->assertForbidden();
        $this->assertDatabaseHas('riwayat_surat', ['id' => $riwayat->id]);

        $this->actingAs($adminUser)
            ->post(route('admin.persetujuan.reject', $riwayat), ['catatan_persetujuan' => 'Coba tolak ulang'])
            ->assertSessionHas('error');
        $this->assertSame(RiwayatSurat::STATUS_DISETUJUI, $riwayat->fresh()->status_surat);

        $template->update(['status_aktif' => false]);
        $this->actingAs($pegawaiUser)->get(route('surat.preview-nomor', $template))->assertNotFound();
    }
}
