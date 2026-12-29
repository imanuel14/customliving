@extends('layouts.app')

@section('title', 'Bespoke Custom Projects | C Living Indonesia')

@section('content')
  @include('partials.announcement')
  @include('partials.header')

  <main class="custom-projects">
    <section class="custom-projects__intro">
      <div class="container">
        <p class="eyebrow">C Living Indonesia · Bespoke Commissions</p>
        <h1>Spaces Shaped by<br><em>Individuality.</em></h1>
        <p class="custom-projects__lede">A portfolio of considered interiors, crafted details, and furniture made for the way each space is lived in.</p>

        <nav class="custom-projects__filters" aria-label="Filter projects by category">
          <a href="{{ route('custom-project') }}"
             @class(['is-active' => $activeCategory === null])
             @if ($activeCategory === null) aria-current="true" @endif>All Projects</a>
          @foreach ($categories as $slug => $label)
            <a href="{{ route('custom-project', ['category' => $slug]) }}"
               @class(['is-active' => $activeCategory === $slug])
               @if ($activeCategory === $slug) aria-current="true" @endif>{{ $label }}</a>
          @endforeach
        </nav>
      </div>
    </section>

    <section class="custom-projects__portfolio" aria-label="Custom project portfolio">
      <div class="container">
        @if ($featuredProject)
          <a class="project-featured" href="{{ route('custom-project.show', $featuredProject) }}">
            <div class="project-featured__image">
              <img src="{{ gambar_url($featuredProject->gambar_sampul) }}" alt="{{ $featuredProject->judul }}" fetchpriority="high">
            </div>
            <div class="project-featured__copy">
              <p class="eyebrow">{{ $categories[$featuredProject->category] ?? 'Bespoke Commission' }}
                @if (filled($featuredProject->location)) · {{ $featuredProject->location }} @endif
              </p>
              <h2>{{ $featuredProject->judul }}</h2>
              <p>{{ $featuredProject->ringkasan }}</p>
              <span class="editorial-link">View Project <span aria-hidden="true">↗</span></span>
            </div>
          </a>

          @if ($gridProjects->isNotEmpty())
            <div class="custom-projects__grid">
              @foreach ($gridProjects as $project)
                <a class="project-card" href="{{ route('custom-project.show', $project) }}">
                  <div class="project-card__image">
                    <img src="{{ gambar_url($project->gambar_sampul) }}" alt="{{ $project->judul }}" loading="lazy">
                  </div>
                  <div class="project-card__copy">
                    <p class="eyebrow">{{ $categories[$project->category] ?? 'Bespoke Commission' }}
                      @if (filled($project->location)) · {{ $project->location }} @endif
                    </p>
                    <h2>{{ $project->judul }}</h2>
                    <p>{{ $project->ringkasan }}</p>
                    <span class="editorial-link">View Project <span aria-hidden="true">↗</span></span>
                  </div>
                </a>
              @endforeach
            </div>
          @endif
        @else
          <div class="catalog__kosong">
            <p class="muted">Project stories will be available soon.</p>
            @if ($activeCategory)
              <a class="editorial-link" href="{{ route('custom-project') }}">View all projects <span aria-hidden="true">↗</span></a>
            @endif
          </div>
        @endif
      </div>
    </section>

    <section class="editorial-cta">
      <div class="container editorial-cta__inner">
        <div>
          <p class="eyebrow eyebrow--light">Bespoke commissions</p>
          <h2>Have a Spatial Brief in Mind?</h2>
          <p>Let us shape a considered response around your project, people, and place.</p>
        </div>
        <a class="editorial-cta__link" href="{{ route('home') }}#contact">Start your project <span aria-hidden="true">↗</span></a>
      </div>
    </section>
  </main>

  @include('partials.footer')
@endsection
