<section id="home" class="hero" aria-roledescription="carousel">
  @foreach ([1,2,3] as $i)
    <img class="hero__slide {{ $i === 1 ? 'is-active' : '' }}"
         src="{{ asset("images/hero/produk1-$i.png") }}" alt="Custom Living interior {{ $i }}"
         @if($i > 1) loading="lazy" @endif>
  @endforeach
  <button class="hero__btn hero__btn--prev" aria-label="Previous">‹</button>
  <button class="hero__btn hero__btn--next" aria-label="Next">›</button>
  <div class="hero__dots">@foreach ([1,2,3] as $i)<button class="{{ $i === 1 ? 'is-active' : '' }}" aria-label="Slide {{ $i }}"></button>@endforeach</div>
</section>