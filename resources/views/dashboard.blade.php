@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2 class="mb-1">Dashboard</h2>
    <p class="text-secondary">Ringkasan bulan {{ $periode }}</p>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Kamar Kosong</div>
                <div class="fs-2 fw-semibold">{{ $kamarKosong }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Kamar Terisi</div>
                <div class="fs-2 fw-semibold">{{ $kamarTerisi }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Belum Bayar</div>
                <div class="fs-2 fw-semibold text-danger">{{ $belumBayar }}</div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-secondary small">Pemasukan Bulan Ini</div>
                <div class="fs-4 fw-semibold">Rp {{ number_format($pemasukan, 0, ',', '.') }}</div>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong>Tagihan Belum Lunas</strong>
            <form method="POST" action="{{ route('pembayaran.generate') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Generate Tagihan Bulan Ini</button>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr><th>Kamar</th><th>Penghuni</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($tagihan as $item)
                    <tr>
                        <td>{{ $item->penghuni->kamar->nomor_kamar }}</td>
                        <td>{{ $item->penghuni->nama }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td><span class="badge bg-danger">Belum</span></td>
                        <td>@include('pembayaran._bayar', ['item' => $item])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada tagihan yang belum lunas bulan ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
