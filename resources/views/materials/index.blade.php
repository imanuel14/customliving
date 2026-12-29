@extends('layouts.app')

@section('title', 'Architectural Material Library | C Living Indonesia')

@section('content')
  @include('partials.announcement')
  @include('partials.header', ['tampilkanMaterial' => true])

  <main class="material-library">
    <section class="material-library__intro">
      <div class="container">
        <p class="eyebrow">C Living Indonesia · Material Library</p>
        <h1>Architectural Material Library<br><em>The Beauty of Materials.</em></h1>
        <p class="material-library__lede">A considered palette of surfaces, tones, and finishes for bespoke spaces and pieces.</p>

        <form class="material-library__search" method="GET" action="{{ route('material') }}" role="search">
          @if ($activeCategory)
            <input type="hidden" name="category" value="{{ $activeCategory }}">
          @endif
          <label class="sr-only" for="material-search">Search materials</label>
          <input id="material-search" name="q" type="search" value="{{ $searchTerm }}"
                 placeholder="Search materials, tones, or finishes">
          <button type="submit" aria-label="Search materials">Search <span aria-hidden="true">↗</span></button>
        </form>

        <nav class="material-library__filters" aria-label="Filter materials by category">
          <a href="{{ route('material', request()->except('category')) }}"
             @class(['is-active' => $activeCategory === null])
             @if ($activeCategory === null) aria-current="true" @endif>All Materials</a>
          @foreach ($categories as $slug => $label)
            <a href="{{ route('material', array_merge(request()->except('category'), ['category' => $slug])) }}"
               @class(['is-active' => $activeCategory === $slug])
               @if ($activeCategory === $slug) aria-current="true" @endif>{{ $label }}</a>
          @endforeach
        </nav>
      </div>
    </section>

    <section class="material-library__list" id="materials" aria-label="Material specimens">
      <div class="container">
        <div class="material-library__list-heading">
          <p class="eyebrow">The collection</p>
          <p class="mono small">{{ str_pad((string) $materials->count(), 2, '0', STR_PAD_LEFT) }} specimens</p>
        </div>

        @if ($materials->isEmpty())
          <div class="catalog__kosong">
            <p class="muted">No materials match this selection.</p>
            <a class="editorial-link" href="{{ route('material') }}">View all materials <span aria-hidden="true">↗</span></a>
          </div>
        @else
          <div class="material-library__grid">
            @foreach ($materials as $material)
              @php
                $representativeProduct = $material->produk->first();
                $materialImage = gambar_url($material->gambar, $representativeProduct?->gambar ?? 'images/hero/produk1.png');
              @endphp
              <article class="material-specimen">
                <div class="material-specimen__index">
                  <span class="mono">{{ $materialNumbers[$material->id] ?? 'MAT-00' }}</span>
                  <span class="mono small">{{ $categories[$material->category] ?? 'Material' }}</span>
                </div>
                <a class="material-specimen__image" href="{{ route('material.show', $material->slug) }}"
                   aria-label="Explore {{ $material->nama }}">
                  <img src="{{ $materialImage }}"
                       alt="{{ $material->gambar ? $material->nama.' material texture' : 'C Living material study for '.$material->nama }}"
                       loading="lazy">
                </a>
                <div class="material-specimen__body">
                  <h2><a href="{{ route('material.show', $material->slug) }}">{{ $material->nama }}</a></h2>
                  <p>{{ $material->deskripsi ?: 'A considered material selected for its character, tactility, and lasting place within an interior.' }}</p>
                  <div class="material-specimen__chips" aria-label="Finish details">
                    @forelse (collect($material->finishes)->take(2) as $finish)
                      <span>{{ $finish['name'] ?? 'Finish' }}</span>
                    @empty
                      <span>Finish details on request</span>
                    @endforelse
                  </div>
                  <a class="editorial-link" href="{{ route('material.show', $material->slug) }}">
                    Explore Material <span aria-hidden="true">↗</span>
                  </a>
                </div>
              </article>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    <section class="editorial-cta">
      <div class="container editorial-cta__inner">
        <div>
          <p class="eyebrow eyebrow--light">Material library</p>
          <h2>Need Physical Material Swatches for Your Studio?</h2>
          <p>Tell us about your project and our team will help you explore the right material palette.</p>
        </div>
        <a class="editorial-cta__link" href="{{ route('home') }}#contact">Request a material sample <span aria-hidden="true">↗</span></a>
      </div>
    </section>
  </main>

  @include('partials.footer')
@endsection
