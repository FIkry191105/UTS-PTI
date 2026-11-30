@extends('layouts.app')

@section('title', 'Ubah Pembayaran')

@section('content')
    <h2 class="mb-3">Ubah Data Pembayaran</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('pembayaran.update', $pembayaran) }}">
            @csrf
            @method('PUT')
            @include('pembayaran._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
