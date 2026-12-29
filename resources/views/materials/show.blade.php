@extends('layouts.app')

@section('title', $material->nama.' Material | C Living Indonesia')

@section('content')
  @include('partials.announcement')
  @include('partials.header', ['tampilkanMaterial' => true])

  @php
    $representativeProduct = $material->produk->first();
    $materialImage = gambar_url($material->gambar, $representativeProduct?->gambar ?? 'images/hero/produk1.png');
    $workshopImage = gambar_url($material->workshop_image, $material->gambar ?? $representativeProduct?->gambar ?? 'images/hero/produk1.png');
  @endphp

  <main class="material-detail">
    <div class="container">
      <nav class="editorial-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
        <a href="{{ route('material') }}">Material</a><span aria-hidden="true">/</span>
        <span aria-current="page">{{ $material->nama }}</span>
      </nav>

      <section class="material-detail__hero">
        <div class="material-detail__copy">
          <span class="material-detail__badge mono">{{ $materialIndex }}</span>
          <p class="eyebrow">{{ $categoryLabel }}</p>
          <h1>{{ $material->nama }}</h1>
          <p class="material-detail__subtitle">A considered surface for spaces shaped around the way you live.</p>
          <p class="material-detail__description">
            {{ $material->deskripsi ?: 'Selected for its individual character and crafted into pieces made to belong. Explore available tones, finishes, and applications with our studio.' }}
          </p>
          <a class="editorial-button" href="{{ route('home') }}#contact">Request Material Sample <span aria-hidden="true">↗</span></a>
        </div>
        <figure class="material-detail__hero-image">
          <img src="{{ $materialImage }}"
               alt="{{ $material->gambar ? 'Close-up of '.$material->nama : 'C Living material study for '.$material->nama }}"
               fetchpriority="high">
          <figcaption class="mono small">{{ $materialIndex }} · {{ $material->nama }}</figcaption>
        </figure>
      </section>
    </div>

    <section class="material-detail__finishes">
      <div class="container">
        <div class="editorial-section-heading">
          <p class="eyebrow">Surface studies</p>
          <h2>Available Finishes &amp; Tones</h2>
        </div>
        @if (count($material->finishes ?? []))
          <div class="material-finish-grid">
            @foreach ($material->finishes as $finish)
              @php
                $swatchColor = $finish['color'] ?? '';
                $swatchColor = is_string($swatchColor) && preg_match('/\A#[a-fA-F0-9]{6}\z/', $swatchColor)
                    ? $swatchColor
                    : '#c9bba5';
              @endphp
              <article class="material-finish">
                <div class="material-finish__swatch" style="--finish-color: {{ $swatchColor }}"></div>
                <p class="mono small">FINISH · {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                <h3>{{ $finish['name'] ?? 'Custom finish' }}</h3>
                <p>{{ $finish['feel'] ?? '' }}</p>
                @if (filled($finish['applications'] ?? null))
                  <p class="material-finish__application"><span class="mono small">APPLICATION</span>{{ $finish['applications'] }}</p>
                @endif
              </article>
            @endforeach
          </div>
        @else
          <p class="editorial-empty">Finish and tone selections are prepared around each project brief. Contact our studio to discuss available samples.</p>
        @endif
      </div>
    </section>

    <section class="material-detail__care">
      <div class="container material-detail__care-grid">
        <div class="material-detail__specifications">
          <p class="eyebrow">Material notes</p>
          <h2>Characteristics &amp; Care</h2>
          @if (count($material->characteristics ?? []))
            <dl class="material-spec-table">
              @foreach ($material->characteristics as $characteristic)
                <div>
                  <dt>{{ $characteristic['label'] ?? 'Characteristic' }}</dt>
                  <dd>{{ $characteristic['value'] ?? '' }}</dd>
                </div>
              @endforeach
            </dl>
          @else
            <p class="editorial-empty">Material specifications are available from our studio on request.</p>
          @endif
          @if (filled($material->care_notes))
            <div class="material-detail__care-notes">
              <h3>Care</h3>
              <p>{{ $material->care_notes }}</p>
            </div>
          @endif
        </div>
        <figure class="material-detail__workshop">
          <img src="{{ $workshopImage }}"
               alt="{{ $material->workshop_image ? 'Workshop craftsmanship for '.$material->nama : 'Material reference for '.$material->nama }}"
               loading="lazy">
          <figcaption class="mono small">{{ $material->workshop_image ? 'CRAFTED WITH CARE' : 'MATERIAL STUDY' }} · C LIVING INDONESIA</figcaption>
        </figure>
      </div>
    </section>

    @if ($material->produk->isNotEmpty())
      <section class="material-detail__pieces">
        <div class="container">
          <div class="editorial-section-heading">
            <p class="eyebrow">From material to form</p>
            <h2>Pieces Crafted in {{ $material->nama }}</h2>
          </div>
          <div class="material-piece-grid">
            @foreach ($material->produk->take(3) as $product)
              <a class="material-piece" href="{{ route('products.show', $product) }}">
                <div class="material-piece__image">
                  <img src="{{ $product->gambar_url }}" alt="{{ $product->nama }}" loading="lazy">
                </div>
                <p class="mono small">{{ $product->kategori?->nama ?? 'C Living Collection' }}</p>
                <h3>{{ $product->nama }}</h3>
                <span class="editorial-link">View piece <span aria-hidden="true">↗</span></span>
              </a>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <section class="editorial-cta">
      <div class="container editorial-cta__inner">
        <div>
          <p class="eyebrow eyebrow--light">Discuss your material palette</p>
          <h2>Bring the Right Material Into Your Project.</h2>
          <p>Our team can help you explore samples, finishes, and applications for your space.</p>
        </div>
        <a class="editorial-cta__link" href="{{ route('home') }}#contact">Speak with our studio <span aria-hidden="true">↗</span></a>
      </div>
    </section>
  </main>

  @include('partials.footer')
@endsection
