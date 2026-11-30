@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar')

@section('content')
    <h2 class="mb-3">Tambah Tipe Kamar</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('tipe-kamar.store') }}">
            @csrf
            @include('tipe-kamar._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('tipe-kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
