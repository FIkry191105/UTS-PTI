<div class="mb-3">
    <label for="penghuni_id" class="form-label">Penghuni</label>
    <select id="penghuni_id" name="penghuni_id" class="form-select @error('penghuni_id') is-invalid @enderror">
        <option value="">-- Pilih penghuni --</option>
        @foreach ($penghunis as $p)
            <option value="{{ $p->id }}" @selected(old('penghuni_id', $pembayaran->penghuni_id ?? '') == $p->id)>
                {{ $p->nama }} (Kamar {{ $p->kamar->nomor_kamar }})
            </option>
        @endforeach
    </select>
    @error('penghuni_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="bulan" class="form-label">Bulan</label>
        <select id="bulan" name="bulan" class="form-select @error('bulan') is-invalid @enderror">
            @foreach (\App\Models\Pembayaran::BULAN as $angka => $nama)
                <option value="{{ $angka }}" @selected(old('bulan', $pembayaran->bulan ?? now()->month) == $angka)>{{ $nama }}</option>
            @endforeach
        </select>
        @error('bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="tahun" class="form-label">Tahun</label>
        <input type="number" id="tahun" name="tahun" min="2020" max="2100" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', $pembayaran->tahun ?? now()->year) }}">
        @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="jumlah" class="form-label">Jumlah (Rp)</label>
    <input type="number" id="jumlah" name="jumlah" min="1" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pembayaran->jumlah ?? '') }}">
    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="belum" @selected(old('status', $pembayaran->status ?? 'belum') === 'belum')>Belum</option>
            <option value="lunas" @selected(old('status', $pembayaran->status ?? 'belum') === 'lunas')>Lunas</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="tanggal_bayar" class="form-label">Tanggal Bayar</label>
        <input type="date" id="tanggal_bayar" name="tanggal_bayar" class="form-control @error('tanggal_bayar') is-invalid @enderror" value="{{ old('tanggal_bayar', isset($pembayaran) ? $pembayaran->tanggal_bayar?->toDateString() : '') }}">
        <div class="form-text">Wajib diisi jika status Lunas.</div>
        @error('tanggal_bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
