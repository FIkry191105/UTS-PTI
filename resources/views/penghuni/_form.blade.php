<div class="row">
    <div class="col-md-6 mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $penghuni->nama ?? '') }}">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="no_hp" class="form-label">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $penghuni->no_hp ?? '') }}">
        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="nik" class="form-label">NIK (16 digit)</label>
    <input type="text" id="nik" name="nik" maxlength="16" inputmode="numeric" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $penghuni->nik ?? '') }}">
    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        @if (isset($penghuni))
            <label class="form-label">Kamar</label>
            <input type="text" class="form-control" value="{{ $penghuni->kamar->nomor_kamar }}" disabled>
            <div class="form-text">Kamar tidak dapat dipindahkan.</div>
        @else
            <label for="kamar_id" class="form-label">Kamar (hanya yang kosong)</label>
            <select id="kamar_id" name="kamar_id" class="form-select @error('kamar_id') is-invalid @enderror">
                <option value="">-- Pilih kamar --</option>
                @foreach ($kamars as $kamar)
                    <option value="{{ $kamar->id }}" @selected(old('kamar_id') == $kamar->id)>
                        {{ $kamar->nomor_kamar }} - {{ $kamar->tipeKamar->nama }}
                    </option>
                @endforeach
            </select>
            @error('kamar_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', isset($penghuni) ? $penghuni->tanggal_masuk->toDateString() : now()->toDateString()) }}">
        @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
