@extends('layouts.app')

@section('title', 'Kamar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Data Kamar</h2>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('kamar.create') }}" class="btn btn-primary">+ Tambah Kamar</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>No. Kamar</th><th>Tipe</th><th>Harga/Bulan</th><th>Status</th>@if (auth()->user()->isAdmin())<th>Aksi</th>@endif</tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->nomor_kamar }}</td>
                        <td>{{ $item->tipeKamar->nama }}</td>
                        <td>Rp {{ number_format($item->tipeKamar->harga_per_bulan, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->status === 'terisi')
                                <span class="badge bg-success">Terisi</span>
                            @else
                                <span class="badge bg-secondary">Kosong</span>
                            @endif
                        </td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-nowrap">
                                <a href="{{ route('kamar.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('kamar.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kamar.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endsection
