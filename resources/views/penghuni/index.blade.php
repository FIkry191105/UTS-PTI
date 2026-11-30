@extends('layouts.app')

@section('title', 'Penghuni')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Data Penghuni</h2>
        <a href="{{ route('penghuni.create') }}" class="btn btn-primary">+ Tambah Penghuni</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Nama</th><th>Kamar</th><th>No. HP</th><th>Tanggal Masuk</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kamar->nomor_kamar }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->tanggal_masuk->format('d M Y') }}</td>
                        <td>
                            @if ($item->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Keluar {{ $item->tanggal_keluar?->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <a href="{{ route('penghuni.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>

                                @if ($item->status_aktif)
                                    <form method="POST" action="{{ route('penghuni.keluar', $item) }}" class="d-flex gap-1" onsubmit="return confirm('Proses penghuni keluar?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="date" name="tanggal_keluar" class="form-control form-control-sm" style="width: 9.5rem" min="{{ $item->tanggal_masuk->toDateString() }}" value="{{ now()->toDateString() }}" aria-label="Tanggal keluar">
                                        <button type="submit" class="btn btn-warning btn-sm">Keluar</button>
                                    </form>
                                @endif

                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('penghuni.destroy', $item) }}" onsubmit="return confirm('Hapus penghuni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada penghuni.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endsection
