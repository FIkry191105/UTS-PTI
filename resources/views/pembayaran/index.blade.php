@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="mb-0">Pembayaran</h2>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('pembayaran.generate') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Generate Tagihan Bulan Ini</button>
            </form>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('pembayaran.create') }}" class="btn btn-outline-primary">+ Tagihan Manual</a>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('pembayaran.index') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label for="bulan" class="form-label mb-1">Bulan</label>
                <select id="bulan" name="bulan" class="form-select">
                    @foreach (\App\Models\Pembayaran::BULAN as $angka => $nama)
                        <option value="{{ $angka }}" @selected($bulan == $angka)>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="tahun" class="form-label mb-1">Tahun</label>
                <input type="number" id="tahun" name="tahun" min="2020" max="2100" class="form-control" value="{{ $tahun }}">
            </div>
            <div class="col-6 col-md-3">
                <label for="status" class="form-label mb-1">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="belum" @selected($status === 'belum')>Belum</option>
                    <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <button type="submit" class="btn btn-secondary w-100">Terapkan Filter</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-header">Periode: {{ \App\Models\Pembayaran::BULAN[$bulan] }} {{ $tahun }}</div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Penghuni</th><th>Kamar</th><th>Jumlah</th><th>Tanggal Bayar</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->penghuni->nama }}</td>
                        <td>{{ $item->penghuni->kamar->nomor_kamar }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->tanggal_bayar?->format('d M Y') ?? '-' }}</td>
                        <td>
                            @if ($item->status === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-danger">Belum</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                @if ($item->status === 'belum')
                                    @include('pembayaran._bayar', ['item' => $item])
                                @endif

                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('pembayaran.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('pembayaran.destroy', $item) }}" onsubmit="return confirm('Hapus data pembayaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data pembayaran pada filter ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $items->links() }}</div>
@endsection
