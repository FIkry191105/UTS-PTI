@extends('layouts.app')

@section('title', 'Ubah Kamar')

@section('content')
    <h2 class="mb-3">Ubah Kamar</h2>
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('kamar.update', $kamar) }}">
            @csrf
            @method('PUT')
            @include('kamar._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div></div>
@endsection
