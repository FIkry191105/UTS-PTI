<div class="mb-3">
    <label for="nama" class="form-label">Nama Tipe</label>
    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $tipeKamar->nama ?? '') }}">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="harga_per_bulan" class="form-label">Harga per Bulan (Rp)</label>
    <input type="number" id="harga_per_bulan" name="harga_per_bulan" min="1" class="form-control @error('harga_per_bulan') is-invalid @enderror" value="{{ old('harga_per_bulan', $tipeKamar->harga_per_bulan ?? '') }}">
    @error('harga_per_bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label for="fasilitas" class="form-label">Fasilitas</label>
    <textarea id="fasilitas" name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas', $tipeKamar->fasilitas ?? '') }}</textarea>
    @error('fasilitas')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
