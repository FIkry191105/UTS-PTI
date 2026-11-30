<form method="POST" action="{{ route('pembayaran.bayar', $item) }}" class="d-flex gap-1">
    @csrf
    @method('PATCH')
    <input type="date" name="tanggal_bayar" class="form-control form-control-sm" style="width: 9.5rem" max="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" aria-label="Tanggal bayar">
    <button type="submit" class="btn btn-success btn-sm">Bayar</button>
</form>
