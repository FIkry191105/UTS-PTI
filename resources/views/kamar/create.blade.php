@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <h2 class="mb-3">Tambah Kamar</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('kamar.store') }}">
            @csrf
            @include('kamar._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
