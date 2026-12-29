@if ($slides->isNotEmpty())
<section id="home" class="hero" data-hero
         role="region" aria-roledescription="carousel" aria-label="Featured interiors">

  @foreach ($slides as $s)
    <div class="hero__slide {{ $loop->first ? 'is-active' : '' }}" data-hero-slide
         role="group" aria-roledescription="slide"
         aria-label="{{ $loop->iteration }} of {{ $loop->count }}"
         aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
      <img src="{{ $s->gambar_url }}" alt="{{ $s->alt ?: 'Custom Living interior' }}"
           @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
    </div>
  @endforeach

  @if ($slides->count() > 1)
    <button type="button" class="hero__btn hero__btn--prev" data-hero-prev
            aria-label="Previous slide">‹</button>
    <button type="button" class="hero__btn hero__btn--next" data-hero-next
            aria-label="Next slide">›</button>

    <div class="hero__nav">
      <div class="hero__dots">
        @foreach ($slides as $s)
          <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-hero-dot
                  aria-label="Go to slide {{ $loop->iteration }}"
                  @if ($loop->first) aria-current="true" @endif></button>
        @endforeach
      </div>

      <button type="button" class="hero__toggle" data-hero-toggle
              aria-label="Pause slideshow" aria-pressed="false">
        <span aria-hidden="true">❚❚</span>
      </button>
    </div>
  @endif
</section>
@endif