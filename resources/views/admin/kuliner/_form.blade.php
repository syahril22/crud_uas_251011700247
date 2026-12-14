@if ($errors->any())
    <div class="alert alert-danger border-0 rounded-4 d-flex gap-3 mb-4" role="alert">
        <i class="bi bi-exclamation-octagon-fill fs-4"></i>
        <div>
            <strong>Data belum dapat disimpan.</strong> Periksa kembali isian berikut:
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-panel h-100">
            <div class="card-panel-body">
                <div class="form-section-title"><i class="bi bi-info-circle"></i> Informasi Tempat</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_tempat" class="form-label">ID Tempat</label>
                        <input type="text" id="id_tempat" class="form-control bg-light fw-bold" value="{{ $idBaru }}" readonly>
                        <div class="form-text">Dibuat otomatis oleh sistem</div>
                    </div>
                    <div class="col-md-8">
                        <label for="nama_tempat" class="form-label">Nama Tempat <span class="req">*</span></label>
                        <input type="text" id="nama_tempat" name="nama_tempat" value="{{ old('nama_tempat', $tempatKuliner->nama_tempat) }}" class="form-control @error('nama_tempat') is-invalid @enderror" placeholder="Contoh: Sate Maranggi Abah Dadang" maxlength="100">
                        @error('nama_tempat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jenis_makanan" class="form-label">Jenis Makanan <span class="req">*</span></label>
                        <select id="jenis_makanan" name="jenis_makanan" class="form-select @error('jenis_makanan') is-invalid @enderror">
                            <option value="">Pilih jenis makanan</option>
                            @foreach ($daftarJenis as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_makanan', $tempatKuliner->jenis_makanan) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_makanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="harga_mulai" class="form-label">Harga Mulai <span class="req">*</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="harga_mulai" name="harga_mulai" value="{{ old('harga_mulai', $tempatKuliner->harga_mulai) }}" class="form-control @error('harga_mulai') is-invalid @enderror" placeholder="25000" min="1000" step="500">
                            @error('harga_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat <span class="req">*</span></label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Nama jalan, nomor, kelurahan, kecamatan, kota" maxlength="255">{{ old('alamat', $tempatKuliner->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section-title mt-4"><i class="bi bi-clock"></i> Jam Operasional</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="jam_buka" class="form-label">Jam Buka <span class="req">*</span></label>
                        <input type="time" id="jam_buka" name="jam_buka" value="{{ old('jam_buka', $tempatKuliner->exists ? $tempatKuliner->jam_buka : '') }}" class="form-control @error('jam_buka') is-invalid @enderror">
                        @error('jam_buka')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="jam_tutup" class="form-label">Jam Tutup <span class="req">*</span></label>
                        <input type="time" id="jam_tutup" name="jam_tutup" value="{{ old('jam_tutup', $tempatKuliner->exists ? $tempatKuliner->jam_tutup : '') }}" class="form-control @error('jam_tutup') is-invalid @enderror">
                        @error('jam_tutup')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-section-title mt-4"><i class="bi bi-card-text"></i> Detail Tambahan</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="fasilitas" class="form-label">Fasilitas</label>
                        <input type="text" id="fasilitas" name="fasilitas" value="{{ old('fasilitas', $tempatKuliner->fasilitas) }}" class="form-control @error('fasilitas') is-invalid @enderror" placeholder="Contoh: Parkir luas, Wi-Fi gratis, Musala" maxlength="150">
                        <div class="form-text">Pisahkan setiap fasilitas dengan tanda koma</div>
                        @error('fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi <span class="req">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Ceritakan menu andalan, suasana, dan keunikan tempat ini" maxlength="1000">{{ old('deskripsi', $tempatKuliner->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-panel mb-4">
            <div class="card-panel-body">
                <div class="form-section-title"><i class="bi bi-image"></i> Gambar Tempat @if (! $tempatKuliner->exists)<span class="req">*</span>@endif</div>
                <div class="upload-box @error('gambar') is-invalid @enderror">
                    <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" aria-label="Unggah gambar">
                    <img id="previewGambar" class="upload-preview {{ $tempatKuliner->exists ? '' : 'd-none' }}" src="{{ $tempatKuliner->exists ? $tempatKuliner->gambar_url : '' }}" alt="Pratinjau gambar">
                    <div id="placeholderGambar" class="upload-placeholder {{ $tempatKuliner->exists ? 'd-none' : '' }}">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong>Klik untuk memilih gambar</strong>
                        <small>JPG, PNG, atau WEBP &middot; maks. 2 MB</small>
                    </div>
                </div>
                @error('gambar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <div class="form-text mt-2" id="namaFile">{{ $tempatKuliner->exists ? 'Biarkan kosong jika tidak ingin mengganti gambar' : 'Gunakan foto makanan atau suasana tempat' }}</div>
            </div>
        </div>

        <div class="card-panel">
            <div class="card-panel-body d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-1"></i> {{ $tempatKuliner->exists ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
                <a href="{{ route('admin.kuliner.index') }}" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#gambar').on('change', function () {
            var file = this.files && this.files[0];
            if (!file) {
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                RasaLoka.toast('warning', 'Ukuran gambar melebihi 2 MB');
            }
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#previewGambar').attr('src', e.target.result).removeClass('d-none');
                $('#placeholderGambar').addClass('d-none');
            };
            reader.readAsDataURL(file);
            $('#namaFile').text(file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)');
        });
    </script>
@endpush
