@extends('layouts.app')

@section('title', 'Tipe Kamar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Tipe Kamar</h2>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('tipe-kamar.create') }}" class="btn btn-primary">+ Tambah Tipe</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Nama</th><th>Harga/Bulan</th><th>Fasilitas</th><th>Jumlah Kamar</th>@if (auth()->user()->isAdmin())<th>Aksi</th>@endif</tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>Rp {{ number_format($item->harga_per_bulan, 0, ',', '.') }}</td>
                        <td>{{ $item->fasilitas ?: '-' }}</td>
                        <td>{{ $item->kamars_count }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-nowrap">
                                <a href="{{ route('tipe-kamar.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('tipe-kamar.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus tipe kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada tipe kamar.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endsection
