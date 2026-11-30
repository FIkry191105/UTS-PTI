<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        $tahun = (int) $request->input('tahun', now()->year);
        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $status = $request->input('status');
        if (! in_array($status, ['belum', 'lunas'], true)) {
            $status = null;
        }

        $items = Pembayaran::with('penghuni.kamar')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pembayaran.index', compact('items', 'bulan', 'tahun', 'status'));
    }

    /**
     * Buat tagihan bulan ini untuk semua penghuni aktif (tanpa duplikat).
     */
    public function generate(): RedirectResponse
    {
        $dibuat = 0;

        Penghuni::with('kamar.tipeKamar')
            ->where('status_aktif', true)
            ->get()
            ->each(function (Penghuni $penghuni) use (&$dibuat) {
                $tagihan = Pembayaran::firstOrCreate(
                    [
                        'penghuni_id' => $penghuni->id,
                        'bulan' => now()->month,
                        'tahun' => now()->year,
                    ],
                    [
                        'jumlah' => $penghuni->kamar->tipeKamar->harga_per_bulan,
                        'status' => 'belum',
                    ]
                );

                if ($tagihan->wasRecentlyCreated) {
                    $dibuat++;
                }
            });

        $pesan = $dibuat > 0
            ? "$dibuat tagihan baru berhasil dibuat."
            : 'Tidak ada tagihan baru. Semua penghuni aktif sudah memiliki tagihan bulan ini.';

        return redirect()->route('pembayaran.index')->with('success', $pesan);
    }

    public function bayar(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        if ($pembayaran->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $data = $request->validateWithBag('bayar', [
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $pembayaran->update([
            'status' => 'lunas',
            'tanggal_bayar' => $data['tanggal_bayar'],
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat sebagai lunas.');
    }

    public function create()
    {
        $penghunis = Penghuni::with('kamar')->orderBy('nama')->get();

        return view('pembayaran.create', compact('penghunis'));
    }

    public function store(Request $request): RedirectResponse
    {
        Pembayaran::create($this->validated($request));

        return redirect()->route('pembayaran.index')
            ->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $penghunis = Penghuni::with('kamar')->orderBy('nama')->get();

        return view('pembayaran.edit', compact('pembayaran', 'penghunis'));
    }

    public function update(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->update($this->validated($request, $pembayaran));

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Pembayaran $pembayaran): RedirectResponse
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }

    private function validated(Request $request, ?Pembayaran $pembayaran = null): array
    {
        $data = $request->validate([
            'penghuni_id' => [
                'required', 'exists:penghunis,id',
                Rule::unique('pembayarans')
                    ->where(fn ($q) => $q
                        ->where('bulan', $request->input('bulan'))
                        ->where('tahun', $request->input('tahun')))
                    ->ignore($pembayaran?->id),
            ],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2020,2100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['belum', 'lunas'])],
            'tanggal_bayar' => ['required_if:status,lunas', 'nullable', 'date'],
        ], [
            'penghuni_id.unique' => 'Penghuni ini sudah memiliki tagihan pada bulan dan tahun tersebut.',
        ]);

        if ($data['status'] === 'belum') {
            $data['tanggal_bayar'] = null;
        }

        return $data;
    }
}
