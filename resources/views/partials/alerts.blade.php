@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@foreach (['keluar', 'bayar'] as $bag)
    @if ($errors->getBag($bag)->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->getBag($bag)->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif
@endforeach
