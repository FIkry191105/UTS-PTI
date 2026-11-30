<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KosTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@kos.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    private function kamarKosong(string $nomor = 'A-01', int $harga = 800000): Kamar
    {
        $tipe = TipeKamar::create(['nama' => 'Tipe '.$nomor, 'harga_per_bulan' => $harga]);

        return Kamar::create(['nomor_kamar' => $nomor, 'tipe_kamar_id' => $tipe->id, 'status' => 'kosong']);
    }

    private function dataPenghuni(Kamar $kamar, array $override = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'nik' => '3211010101010099',
            'kamar_id' => $kamar->id,
            'tanggal_masuk' => '2026-11-01',
        ], $override);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboard_dapat_dibuka_setelah_login(): void
    {
        $this->actingAs($this->user('petugas'))->get('/dashboard')->assertOk();
    }

    public function test_petugas_tidak_boleh_membuka_halaman_admin(): void
    {
        $petugas = $this->user('petugas');

        $this->actingAs($petugas)->get(route('kamar.create'))->assertForbidden();
        $this->actingAs($petugas)->get(route('tipe-kamar.create'))->assertForbidden();
    }

    public function test_admin_boleh_membuka_halaman_admin(): void
    {
        $this->actingAs($this->user('admin'))->get(route('kamar.create'))->assertOk();
    }

    public function test_menambah_penghuni_mengubah_kamar_menjadi_terisi(): void
    {
        $kamar = $this->kamarKosong();

        $this->actingAs($this->user('petugas'))
            ->post(route('penghuni.store'), $this->dataPenghuni($kamar))
            ->assertRedirect(route('penghuni.index'));

        $this->assertSame('terisi', $kamar->fresh()->status);
        $this->assertDatabaseHas('penghunis', ['nik' => '3211010101010099', 'status_aktif' => 1]);
    }

    public function test_kamar_terisi_tidak_bisa_dipilih_lagi(): void
    {
        $kamar = $this->kamarKosong();
        $kamar->update(['status' => 'terisi']);

        $this->actingAs($this->user('petugas'))
            ->post(route('penghuni.store'), $this->dataPenghuni($kamar))
            ->assertSessionHasErrors('kamar_id');

        $this->assertDatabaseCount('penghunis', 0);
    }

    public function test_nik_harus_16_digit(): void
    {
        $kamar = $this->kamarKosong();

        $this->actingAs($this->user('petugas'))
            ->post(route('penghuni.store'), $this->dataPenghuni($kamar, ['nik' => '123']))
            ->assertSessionHasErrors('nik');
    }

    public function test_penghuni_keluar_mengosongkan_kamar(): void
    {
        $kamar = $this->kamarKosong();
        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->post(route('penghuni.store'), $this->dataPenghuni($kamar));
        $penghuni = Penghuni::firstOrFail();

        $this->actingAs($petugas)
            ->patch(route('penghuni.keluar', $penghuni), ['tanggal_keluar' => '2026-11-20'])
            ->assertRedirect(route('penghuni.index'));

        $this->assertFalse($penghuni->fresh()->status_aktif);
        $this->assertSame('kosong', $kamar->fresh()->status);
    }

    public function test_generate_tagihan_tidak_membuat_data_ganda(): void
    {
        $kamar = $this->kamarKosong('A-01', 800000);
        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->post(route('penghuni.store'), $this->dataPenghuni($kamar));

        $this->actingAs($petugas)->post(route('pembayaran.generate'));
        $this->actingAs($petugas)->post(route('pembayaran.generate'));

        $this->assertSame(1, Pembayaran::count());
        $this->assertSame(800000, (int) Pembayaran::first()->jumlah);
    }

    public function test_tagihan_dapat_ditandai_lunas(): void
    {
        $kamar = $this->kamarKosong();
        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->post(route('penghuni.store'), $this->dataPenghuni($kamar));
        $this->actingAs($petugas)->post(route('pembayaran.generate'));
        $tagihan = Pembayaran::firstOrFail();

        $this->actingAs($petugas)
            ->patch(route('pembayaran.bayar', $tagihan), ['tanggal_bayar' => now()->toDateString()]);

        $this->assertSame('lunas', $tagihan->fresh()->status);
    }

    public function test_tipe_kamar_yang_masih_dipakai_tidak_bisa_dihapus(): void
    {
        $kamar = $this->kamarKosong();

        $this->actingAs($this->user('admin'))
            ->delete(route('tipe-kamar.destroy', $kamar->tipe_kamar_id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tipe_kamars', ['id' => $kamar->tipe_kamar_id]);
    }

    public function test_petugas_tidak_boleh_menghapus_penghuni(): void
    {
        $kamar = $this->kamarKosong();
        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->post(route('penghuni.store'), $this->dataPenghuni($kamar));

        $this->actingAs($petugas)
            ->delete(route('penghuni.destroy', Penghuni::firstOrFail()))
            ->assertForbidden();
    }
}
