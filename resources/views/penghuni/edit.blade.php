@extends('layouts.app')

@section('title', 'Ubah Penghuni')

@section('content')
    <h2 class="mb-3">Ubah Data Penghuni</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('penghuni.update', $penghuni) }}">
            @csrf
            @method('PUT')
            @include('penghuni._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('penghuni.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
