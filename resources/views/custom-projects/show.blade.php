@extends('layouts.app')

@section('title', $customProject->judul.' | C Living Indonesia')

@section('content')
  @include('partials.announcement')
  @include('partials.header')

  <main class="custom-project-detail">
    <div class="container">
      <nav class="editorial-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
        <a href="{{ route('custom-project') }}">Custom Project</a><span aria-hidden="true">/</span>
        <span aria-current="page">{{ $customProject->judul }}</span>
      </nav>

      <header class="project-detail__header">
        <p class="eyebrow">{{ $customProject->location ?: 'Bespoke commission · C Living Indonesia' }}</p>
        <h1>{{ $customProject->judul }}</h1>
        <p>{{ $customProject->ringkasan }}</p>
        <a class="editorial-button" href="{{ route('home') }}#contact">Start a Similar Project <span aria-hidden="true">↗</span></a>
      </header>

      <figure class="project-detail__cover">
        <img src="{{ gambar_url($customProject->gambar_sampul) }}" alt="{{ $customProject->judul }}" fetchpriority="high">
      </figure>

      <dl class="project-detail__metadata">
        <div><dt>Category</dt><dd>{{ $categoryLabel }}</dd></div>
        <div><dt>Scope</dt><dd>{{ $customProject->scope ?: 'Details available on request' }}</dd></div>
        <div>
          <dt>Materials</dt>
          <dd>{{ collect($customProject->materials ?? [])->pluck('name')->filter()->implode(', ') ?: 'Details available on request' }}</dd>
        </div>
        <div><dt>Location</dt><dd>{{ $customProject->location ?: 'Details available on request' }}</dd></div>
      </dl>
    </div>

    <section class="project-detail__brief">
      <div class="container project-detail__brief-grid">
        <div class="project-detail__brief-copy">
          <p class="eyebrow">Design &amp; production brief</p>
          <h2>Made for this place.<br><em>Made to belong.</em></h2>
          <p class="project-detail__story">{{ $customProject->deskripsi }}</p>
          @if (count($customProject->deliverables ?? []))
            <div class="project-detail__deliverables">
              <h3>Project deliverables</h3>
              <ul>
                @foreach ($customProject->deliverables as $deliverable)
                  @if (filled($deliverable['name'] ?? null))
                    <li>{{ $deliverable['name'] }}</li>
                  @endif
                @endforeach
              </ul>
            </div>
          @endif
        </div>
        <figure class="project-detail__workshop">
          <img src="{{ gambar_url($customProject->workshop_image, $customProject->galeri[0] ?? $customProject->gambar_sampul) }}"
               alt="{{ $customProject->workshop_image ? 'Workshop craftsmanship for '.$customProject->judul : 'Project detail from '.$customProject->judul }}"
               loading="lazy">
          <figcaption class="mono small">{{ $customProject->workshop_image ? 'WORKSHOP FABRICATION' : 'PROJECT DETAIL' }} · C LIVING</figcaption>
        </figure>
      </div>
    </section>

    @if (count($customProject->pieces ?? []))
      <section class="project-detail__pieces">
        <div class="container">
          <div class="editorial-section-heading">
            <p class="eyebrow">Made for this residence</p>
            <h2>Pieces Crafted for This Project</h2>
          </div>
          <div class="project-piece-grid">
            @foreach ($customProject->pieces as $piece)
              @if (filled($piece['title'] ?? null))
                <article class="project-piece">
                  <div class="project-piece__image">
                    <img src="{{ gambar_url($piece['image'] ?? null, $customProject->gambar_sampul) }}"
                         alt="{{ $piece['title'] }} for {{ $customProject->judul }}" loading="lazy">
                  </div>
                  <p class="mono small">BESPOKE PIECE · {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                  <h3>{{ $piece['title'] }}</h3>
                  @if (filled($piece['dimensions'] ?? null))
                    <p>{{ $piece['dimensions'] }}</p>
                  @endif
                  @if (filled($piece['finish'] ?? null))
                    <p class="project-piece__finish">{{ $piece['finish'] }}</p>
                  @endif
                </article>
              @endif
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @if ($customProject->galeri)
      <section class="project-detail__gallery-section">
        <div class="container project-detail__gallery">
          @foreach ($customProject->galeri as $image)
            <img src="{{ gambar_url($image) }}" alt="{{ $customProject->judul }} — project photograph {{ $loop->iteration }}" loading="lazy">
          @endforeach
        </div>
      </section>
    @endif

    <section class="editorial-cta">
      <div class="container editorial-cta__inner">
        <div>
          <p class="eyebrow eyebrow--light">Residential · Hospitality · Bespoke</p>
          <h2>Have a Residential or Hospitality Brief?</h2>
          <p>Share the first outline with our studio. We will help shape the next steps.</p>
        </div>
        <a class="editorial-cta__link" href="{{ route('home') }}#contact">Begin a conversation <span aria-hidden="true">↗</span></a>
      </div>
    </section>
  </main>

  @include('partials.footer')
@endsection
