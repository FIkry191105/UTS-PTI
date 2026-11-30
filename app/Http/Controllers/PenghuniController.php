<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    public function index()
    {
        $items = Penghuni::with('kamar')->latest('id')->paginate(10);

        return view('penghuni.index', compact('items'));
    }

    public function create()
    {
        $kamars = Kamar::with('tipeKamar')
            ->where('status', 'kosong')
            ->orderBy('nomor_kamar')
            ->get();

        return view('penghuni.create', compact('kamars'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules() + [
            'kamar_id' => ['required', Rule::exists('kamars', 'id')->where('status', 'kosong')],
        ]);

        // Simpan penghuni dan ubah status kamar dalam satu transaksi
        DB::transaction(function () use ($data) {
            $kamar = Kamar::lockForUpdate()->findOrFail($data['kamar_id']);

            if ($kamar->status !== 'kosong') {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamar tersebut sudah terisi.',
                ]);
            }

            Penghuni::create($data);
            $kamar->update(['status' => 'terisi']);
        });

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil ditambahkan dan kamar ditandai terisi.');
    }

    public function edit(Penghuni $penghuni)
    {
        $penghuni->load('kamar');

        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        // Kamar tidak dapat dipindahkan pada versi ini
        $penghuni->update($request->validate($this->rules($penghuni)));

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function keluar(Request $request, Penghuni $penghuni): RedirectResponse
    {
        if (! $penghuni->status_aktif) {
            return redirect()->route('penghuni.index')
                ->with('error', 'Penghuni ini sudah tidak aktif.');
        }

        $data = $request->validateWithBag('keluar', [
            'tanggal_keluar' => [
                'required', 'date',
                'after_or_equal:'.$penghuni->tanggal_masuk->toDateString(),
            ],
        ]);

        DB::transaction(function () use ($penghuni, $data) {
            $penghuni->update([
                'tanggal_keluar' => $data['tanggal_keluar'],
                'status_aktif' => false,
            ]);
            $penghuni->kamar()->update(['status' => 'kosong']);
        });

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni telah keluar dan kamar kembali kosong.');
    }

    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        if ($penghuni->pembayarans()->exists()) {
            return redirect()->route('penghuni.index')
                ->with('error', 'Penghuni tidak dapat dihapus karena sudah memiliki data pembayaran.');
        }

        DB::transaction(function () use ($penghuni) {
            if ($penghuni->status_aktif) {
                $penghuni->kamar()->update(['status' => 'kosong']);
            }
            $penghuni->delete();
        });

        return redirect()->route('penghuni.index')
            ->with('success', 'Penghuni berhasil dihapus.');
    }

    private function rules(?Penghuni $penghuni = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'nik' => [
                'required', 'digits:16',
                Rule::unique('penghunis', 'nik')->ignore($penghuni?->id),
            ],
            'tanggal_masuk' => ['required', 'date'],
        ];
    }
}
