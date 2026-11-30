<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    public function index()
    {
        $items = Kamar::with('tipeKamar')->orderBy('nomor_kamar')->paginate(10);

        return view('kamar.index', compact('items'));
    }

    public function create()
    {
        $tipes = TipeKamar::orderBy('nama')->get();

        return view('kamar.create', compact('tipes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        // status selalu dimulai dari kosong; selanjutnya diatur otomatis
        // oleh proses penghuni masuk dan keluar
        Kamar::create($data + ['status' => 'kosong']);

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        $tipes = TipeKamar::orderBy('nama')->get();

        return view('kamar.edit', compact('kamar', 'tipes'));
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $kamar->update($request->validate($this->rules($kamar)));

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar): RedirectResponse
    {
        if ($kamar->penghunis()->exists()) {
            return redirect()->route('kamar.index')
                ->with('error', 'Kamar tidak dapat dihapus karena memiliki data penghuni.');
        }

        $kamar->delete();

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    private function rules(?Kamar $kamar = null): array
    {
        return [
            'nomor_kamar' => [
                'required', 'string', 'max:10',
                Rule::unique('kamars', 'nomor_kamar')->ignore($kamar?->id),
            ],
            'tipe_kamar_id' => ['required', 'exists:tipe_kamars,id'],
        ];
    }
}
