<div class="mb-3">
    <label for="nomor_kamar" class="form-label">Nomor Kamar</label>
    <input type="text" id="nomor_kamar" name="nomor_kamar" class="form-control @error('nomor_kamar') is-invalid @enderror" value="{{ old('nomor_kamar', $kamar->nomor_kamar ?? '') }}">
    @error('nomor_kamar')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="tipe_kamar_id" class="form-label">Tipe Kamar</label>
    <select id="tipe_kamar_id" name="tipe_kamar_id" class="form-select @error('tipe_kamar_id') is-invalid @enderror">
        <option value="">-- Pilih tipe --</option>
        @foreach ($tipes as $tipe)
            <option value="{{ $tipe->id }}" @selected(old('tipe_kamar_id', $kamar->tipe_kamar_id ?? '') == $tipe->id)>
                {{ $tipe->nama }} (Rp {{ number_format($tipe->harga_per_bulan, 0, ',', '.') }})
            </option>
        @endforeach
    </select>
    @error('tipe_kamar_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
