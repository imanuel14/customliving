<section id="about" class="about">
  <div class="container about__grid">

    <div class="about__intro">
      <p class="eyebrow">{{ pengaturan('about_eyebrow') }}</p>
      <h2 class="h2">{!! nl2br(e(pengaturan('about_judul'))) !!}</h2>
      <p class="muted">{{ pengaturan('about_paragraf') }}</p>

      <div class="stats">
        @foreach (pengaturan('about_stats') as $st)
          <div>
            <strong>{{ $st['angka'] ?? '' }}</strong>
            <span>{{ $st['label'] ?? '' }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <div class="about__cards">
      @foreach ($aboutCards as $card)
        <article class="about__card">
          <img src="{{ $card['image'] }}" alt="" loading="lazy">
          <div class="about__card-heading">
            <h3>{{ $card['title'] }}</h3>
          </div>
          <p>{{ $card['description'] }}</p>
        </article>
      @endforeach
    </div>

  </div>
</section>