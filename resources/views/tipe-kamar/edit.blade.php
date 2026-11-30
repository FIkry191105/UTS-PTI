@extends('layouts.app')

@section('title', 'Ubah Tipe Kamar')

@section('content')
    <h2 class="mb-3">Ubah Tipe Kamar</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('tipe-kamar.update', $tipeKamar) }}">
            @csrf
            @method('PUT')
            @include('tipe-kamar._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('tipe-kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
