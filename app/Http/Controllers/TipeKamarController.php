<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TipeKamarController extends Controller
{
    public function index()
    {
        $items = TipeKamar::withCount('kamars')->orderBy('nama')->paginate(10);

        return view('tipe-kamar.index', compact('items'));
    }

    public function create()
    {
        return view('tipe-kamar.create');
    }

    public function store(Request $request): RedirectResponse
    {
        TipeKamar::create($this->validated($request));

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(TipeKamar $tipeKamar)
    {
        return view('tipe-kamar.edit', compact('tipeKamar'));
    }

    public function update(Request $request, TipeKamar $tipeKamar): RedirectResponse
    {
        $tipeKamar->update($this->validated($request));

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(TipeKamar $tipeKamar): RedirectResponse
    {
        if ($tipeKamar->kamars()->exists()) {
            return redirect()->route('tipe-kamar.index')
                ->with('error', 'Tipe kamar tidak dapat dihapus karena masih dipakai oleh kamar.');
        }

        $tipeKamar->delete();

        return redirect()->route('tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'harga_per_bulan' => ['required', 'integer', 'min:1'],
            'fasilitas' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
