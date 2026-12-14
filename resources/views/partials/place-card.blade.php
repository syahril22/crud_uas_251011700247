<article class="place-card">
    <a href="{{ route('tempat.show', $tempat) }}" class="place-media">
        <img src="{{ $tempat->gambar_url }}" alt="{{ $tempat->nama_tempat }}" loading="lazy">
        <span class="status-pill {{ $tempat->sedang_buka ? 'buka' : 'tutup' }}">{{ $tempat->sedang_buka ? 'Buka' : 'Tutup' }}</span>
        <span class="place-price">Mulai {{ $tempat->harga_format }}</span>
    </a>
    <div class="place-body">
        <span class="badge-jenis"><i class="bi {{ $tempat->ikon }}"></i>{{ $tempat->jenis_makanan }}</span>
        <h3 class="place-title"><a href="{{ route('tempat.show', $tempat) }}">{{ $tempat->nama_tempat }}</a></h3>
        <p class="place-address"><i class="bi bi-geo-alt"></i><span>{{ $tempat->alamat }}</span></p>
        <div class="place-footer">
            <span><i class="bi bi-clock"></i> {{ $tempat->jam_operasional }}</span>
            <a href="{{ route('tempat.show', $tempat) }}" class="place-link">Detail <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</article>
