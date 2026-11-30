@extends('layouts.app')

@section('title', 'Tambah Penghuni')

@section('content')
    <h2 class="mb-3">Tambah Penghuni</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('penghuni.store') }}">
            @csrf
            @include('penghuni._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('penghuni.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
