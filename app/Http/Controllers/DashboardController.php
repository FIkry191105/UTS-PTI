<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $bulan = now()->month;
        $tahun = now()->year;
        $periode = Pembayaran::BULAN[$bulan].' '.$tahun;

        $kamarKosong = Kamar::where('status', 'kosong')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();

        $belumBayar = Pembayaran::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'belum')
            ->count();

        $pemasukan = Pembayaran::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'lunas')
            ->sum('jumlah');

        $tagihan = Pembayaran::with('penghuni.kamar')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'belum')
            ->latest('id')
            ->get();

        return view('dashboard', compact(
            'periode', 'kamarKosong', 'kamarTerisi', 'belumBayar', 'pemasukan', 'tagihan'
        ));
    }
}
