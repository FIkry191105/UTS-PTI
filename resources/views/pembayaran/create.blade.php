@extends('layouts.app')

@section('title', 'Tambah Tagihan')

@section('content')
    <h2 class="mb-3">Tambah Tagihan Manual</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('pembayaran.store') }}">
            @csrf
            @include('pembayaran._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
