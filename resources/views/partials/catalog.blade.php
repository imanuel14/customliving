@php
  $namaMaterial = $materialAktif ? $material->firstWhere('slug', $materialAktif)?->nama : null;
  $namaKategori = $aktif ? $kategori->firstWhere('slug', $aktif)?->nama : null;

  // Label "View": isi katalog yang sedang tampil. Tanpa filter apa pun = Collection.
  $mode = collect([
      $aktif === 'custom-made' ? 'Custom Project' : ($aktif ? ($namaKategori ?? $aktif) : null),
      $tampilkanMaterial ? 'Material' : null,
      $namaMaterial,
  ])->filter()->implode(' · ') ?: 'Collection';

  // Chip yang sedang aktif
  $modeCollection = ! $aktif && ! $tampilkanMaterial;
  $modeCustom     = $aktif === 'custom-made' && ! $tampilkanMaterial;
  $modeMaterial   = $tampilkanMaterial;
@endphp

<section id="catalog" class="catalog">
  <div class="container">
    <p class="eyebrow">{{ pengaturan('catalog_eyebrow') }}</p>
    <h2 class="h2">{{ pengaturan('catalog_judul') }}</h2>
    <p class="muted">{{ pengaturan('catalog_deskripsi') }}</p>

    {{-- Filter katalog produk. Custom Project mengarah ke portofolio yang dikelola terpisah. --}}
    <div class="filter">
      <div class="chips chips--mode" role="group" aria-label="Catalog view">
        <a href="{{ route('custom-project') }}"
           class="chip {{ $modeCustom ? 'is-active' : '' }}"
           @if ($modeCustom) aria-current="true" @endif>Custom Project</a>

        <a href="{{ route('collection') }}"
           class="chip {{ $modeCollection ? 'is-active' : '' }}"
           @if ($modeCollection) aria-current="true" @endif>Collection</a>

        <a href="{{ route('material') }}"
           class="chip {{ $modeMaterial ? 'is-active' : '' }}"
           @if ($modeMaterial) aria-current="true" @endif>Material</a>
      </div>

      <span class="mono small" aria-live="polite">
        Showing {{ $produk->count() }} {{ $produk->count() === 1 ? 'piece' : 'pieces' }}
      </span>
    </div>

    {{-- Daftar produk: slider --}}
    @if ($produk->isEmpty())
      <div class="catalog__kosong">
        <p class="muted">No products match this filter yet.</p>
        <a class="chip" href="{{ route('collection') }}">Reset filter</a>
      </div>
    @else
      <div class="slider" data-slider>
        <div class="slider__bar">
          <span class="mono small slider__mode">View: {{ $mode }}</span>

          <div class="slider__controls">
            <button type="button" class="slider__btn" data-slider-prev
                    aria-label="Previous products" aria-controls="daftar-produk">‹</button>
            <button type="button" class="slider__btn" data-slider-next
                    aria-label="Next products" aria-controls="daftar-produk">›</button>
          </div>
        </div>

        <div class="slider__track" id="daftar-produk" data-slider-track
             role="region" aria-roledescription="carousel" aria-label="Product list" tabindex="0">
          @foreach ($produk as $p)
            <div class="slide-card" role="group" aria-roledescription="slide"
                 aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
              @include('partials.product-card', ['p' => $p])
            </div>
          @endforeach
        </div>

        <div class="slider__progress" aria-hidden="true"><span data-slider-bar></span></div>
      </div>
    @endif
  </div>
</section>