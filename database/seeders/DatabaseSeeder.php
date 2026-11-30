<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (password di-hash otomatis oleh cast 'hashed' pada model User)
        User::create([
            'name' => 'Admin Kos',
            'email' => 'admin@kos.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Petugas Kos',
            'email' => 'petugas@kos.test',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $standar = TipeKamar::create([
            'nama' => 'Standar',
            'harga_per_bulan' => 800000,
            'fasilitas' => 'Kasur, lemari, kamar mandi luar',
        ]);
        $ac = TipeKamar::create([
            'nama' => 'AC',
            'harga_per_bulan' => 1200000,
            'fasilitas' => 'AC, kasur, lemari, kamar mandi dalam',
        ]);

        foreach ([['A-01', $standar], ['A-02', $standar], ['A-03', $ac], ['B-01', $ac], ['B-02', $ac]] as [$nomor, $tipe]) {
            Kamar::create(['nomor_kamar' => $nomor, 'tipe_kamar_id' => $tipe->id]);
        }

        $data = [
            ['Rizky Pratama', '081234567890', '3211010101010001', 'A-03', now()->subMonths(3)->toDateString()],
            ['Dina Safitri', '081311112222', '3211010101010002', 'A-01', now()->subMonths(2)->toDateString()],
            ['Fajar Nugraha', '085799990000', '3211010101010003', 'B-02', now()->subMonth()->toDateString()],
        ];

        foreach ($data as [$nama, $hp, $nik, $nomorKamar, $masuk]) {
            $kamar = Kamar::where('nomor_kamar', $nomorKamar)->firstOrFail();

            $penghuni = Penghuni::create([
                'nama' => $nama,
                'no_hp' => $hp,
                'nik' => $nik,
                'kamar_id' => $kamar->id,
                'tanggal_masuk' => $masuk,
            ]);
            $kamar->update(['status' => 'terisi']);

            // tagihan bulan berjalan; Fajar sudah lunas
            $lunas = $nama === 'Fajar Nugraha';
            Pembayaran::create([
                'penghuni_id' => $penghuni->id,
                'bulan' => now()->month,
                'tahun' => now()->year,
                'jumlah' => $kamar->tipeKamar->harga_per_bulan,
                'status' => $lunas ? 'lunas' : 'belum',
                'tanggal_bayar' => $lunas ? now()->startOfMonth()->addDays(2)->toDateString() : null,
            ]);
        }
    }
}
