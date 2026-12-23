<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\User;
use App\Services\AkunService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\KantorTestCase;

class AkunTest extends KantorTestCase
{
    public function test_admin_creates_an_account_with_a_temporary_password_that_must_be_changed(): void
    {
        $orang = Pegawai::query()->whereDoesntHave('user')->firstOrFail();
        $this->actingAs($this->admin)->get(route('admin.akun.create'))->assertOk()->assertSee($orang->nama)->assertDontSee($this->pegawai->pegawai->nip);
        $this->post(route('admin.akun.store'), ['pegawai_id' => $orang->id, 'email' => 'baru@instansi.local', 'role' => 'pegawai'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.akun.index'));

        $sandi = decrypt(session('sandi_sementara'))['sandi'];
        $this->assertMatchesRegularExpression('/^[A-Za-z2-9]{4}-[A-Za-z2-9]{4}-[A-Za-z2-9]{4}$/', $sandi);
        $this->get(route('admin.akun.index'))->assertOk()->assertSee($sandi);
        $this->get(route('admin.akun.index'))->assertOk()->assertDontSee($sandi);
        $this->post(route('logout'));

        $this->post(route('login.attempt'), ['email' => 'baru@instansi.local', 'password' => $sandi])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('akun-saya.edit'));
        $this->get(route('surat.katalog'))->assertRedirect(route('akun-saya.edit'));
        $this->get(route('akun-saya.edit'))->assertOk()->assertSee('Ganti Kata Sandi');

        $this->put(route('akun-saya.sandi'), ['sandi_lama' => $sandi, 'sandi_baru' => 'kantor2026', 'sandi_baru_confirmation' => 'kantor2026'])
            ->assertSessionHasNoErrors()->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk();
        $akun = User::query()->where('email', 'baru@instansi.local')->firstOrFail();
        $this->assertSame($orang->nama, $akun->name);
        $this->assertFalse($akun->wajib_ganti_sandi);
        $this->assertNotNull($akun->terakhir_masuk);
        $this->assertTrue(Hash::check('kantor2026', $akun->password));
    }

    public function test_password_change_rejects_wrong_weak_or_mismatched_input(): void
    {
        $this->actingAs($this->pegawai);
        $lama = User::KATA_SANDI_CONTOH;
        foreach ([
            [['sandi_lama' => 'salah', 'sandi_baru' => 'kantor2026', 'sandi_baru_confirmation' => 'kantor2026'], 'sandi_lama'],
            [['sandi_lama' => $lama, 'sandi_baru' => 'pendek1', 'sandi_baru_confirmation' => 'pendek1'], 'sandi_baru'],
            [['sandi_lama' => $lama, 'sandi_baru' => 'tanpaangka', 'sandi_baru_confirmation' => 'tanpaangka'], 'sandi_baru'],
            [['sandi_lama' => $lama, 'sandi_baru' => $lama, 'sandi_baru_confirmation' => $lama], 'sandi_baru'],
            [['sandi_lama' => $lama, 'sandi_baru' => 'kantor2026', 'sandi_baru_confirmation' => 'kantor2027'], 'sandi_baru'],
        ] as [$isi, $kolom]) {
            $this->put(route('akun-saya.sandi'), $isi)->assertSessionHasErrors($kolom);
        }
        $this->assertTrue(Hash::check($lama, $this->pegawai->fresh()->password));
    }

    public function test_admin_cannot_lock_themself_out(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.akun.update', $this->admin), ['email' => $this->admin->email, 'role' => 'pegawai', 'status_aktif' => '1'])
            ->assertSessionHasErrors('role');
        $this->put(route('admin.akun.update', $this->admin), ['email' => $this->admin->email, 'role' => 'admin', 'status_aktif' => '0'])
            ->assertSessionHasErrors('role');
        $this->delete(route('admin.akun.destroy', $this->admin))->assertSessionHas('error');
        $this->post(route('admin.akun.reset-sandi', $this->admin))->assertRedirect(route('akun-saya.edit'));
        $this->put(route('admin.pegawai.update', $this->admin->pegawai), [...$this->admin->pegawai->only(['nip', 'nama', 'pangkat_golongan', 'jabatan', 'unit_kerja']), 'status_aktif' => '0'])
            ->assertSessionHasErrors('status_aktif');

        $this->assertTrue($this->admin->fresh()->bisaMasuk());
        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_deactivated_account_is_signed_out_and_cannot_sign_in(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.akun.update', $this->pegawai), ['email' => $this->pegawai->email, 'role' => 'pegawai', 'status_aktif' => '0'])
            ->assertSessionHasNoErrors();
        $this->actingAs($this->pegawai->fresh())->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.attempt'), ['email' => $this->pegawai->email, 'password' => User::KATA_SANDI_CONTOH])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_reset_closes_every_session_and_own_change_keeps_the_current_one(): void
    {
        config(['session.driver' => 'database']);
        $sesi = fn (string $id): array => ['id' => $id, 'user_id' => $this->pegawai->id, 'payload' => '', 'last_activity' => time()];
        DB::table('sessions')->insert([$sesi('ini'), $sesi('laptop'), $sesi('ponsel')]);
        $layanan = app(AkunService::class);

        $this->assertSame(2, $layanan->jumlahSesiLain($this->pegawai, 'ini'));
        $layanan->tutupSesi($this->pegawai, 'ini');
        $this->assertSame(['ini'], DB::table('sessions')->pluck('id')->all());
        $tokenLama = $this->pegawai->remember_token;

        $sandi = $layanan->setelUlangSandi($this->pegawai);
        $this->assertSame(0, DB::table('sessions')->count());
        $this->assertNotSame($tokenLama, $this->pegawai->fresh()->remember_token);
        $this->assertTrue($this->pegawai->fresh()->wajib_ganti_sandi);
        $this->assertTrue(Hash::check($sandi, $this->pegawai->fresh()->password));
    }

    public function test_account_with_letters_is_kept_and_an_unused_one_can_be_deleted(): void
    {
        $surat = $this->buatSurat($this->pegawai);
        $this->actingAs($this->admin)->delete(route('admin.akun.destroy', $this->pegawai))->assertSessionHas('error');
        $this->delete(route('arsip.destroy', $surat));
        $this->delete(route('admin.akun.destroy', $this->pegawai))->assertSessionHas('error');
        $this->assertModelExists($this->pegawai);

        $kosong = User::query()->create(['name' => 'Belum Dipakai', 'email' => 'kosong@instansi.local', 'password' => 'rahasia99', 'role' => 'pegawai']);
        $this->delete(route('admin.akun.destroy', $kosong))->assertSessionHas('status');
        $this->assertModelMissing($kosong);
    }

    public function test_account_name_follows_employee_data_and_linked_employee_cannot_be_deleted(): void
    {
        $data = $this->pegawai->pegawai->only(['nip', 'pangkat_golongan', 'jabatan', 'unit_kerja']);
        $this->actingAs($this->admin)->put(route('admin.pegawai.update', $this->pegawai->pegawai), [...$data, 'nama' => 'Budi Santoso, S.H., M.Kn.', 'status_aktif' => '1']);
        $this->assertSame('Budi Santoso, S.H., M.Kn.', $this->pegawai->fresh()->name);

        $this->delete(route('admin.pegawai.destroy', $this->pegawai->pegawai))->assertSessionHas('error');
        $this->assertModelExists($this->pegawai->pegawai);
    }

    public function test_sample_password_is_flagged_and_pegawai_cannot_open_admin_pages(): void
    {
        $this->post(route('login.attempt'), ['email' => $this->pegawai->email, 'password' => User::KATA_SANDI_CONTOH])->assertSessionHas('peringatan');
        foreach (['admin.akun.index', 'admin.akun.create', 'admin.log.index', 'admin.terhapus.index', 'admin.pegawai.impor'] as $rute) {
            $this->get(route($rute))->assertForbidden();
        }
        $this->post(route('admin.akun.reset-sandi', $this->admin))->assertForbidden();
    }
}
