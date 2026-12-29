@if ($berita->isNotEmpty())
  <section id="news" class="news">
    <div class="container">
      <p class="eyebrow">{{ pengaturan('news_eyebrow') }}</p>
      <div class="news__head">
        <h2 class="h2">{{ pengaturan('news_judul') }}</h2>
        <span class="muted small">{{ pengaturan('news_subjudul') }}</span>
      </div>

      <div class="grid">
        @foreach ($berita as $b)
          <article class="news-card">
            <div class="news-card__img">
              <img src="{{ $b->gambar_url }}" alt="{{ $b->judul }}" width="1200" height="675" loading="lazy">
              <div class="news-card__cap">
                <span class="tag">{{ $b->tanggal->format('d F Y') }}</span>
                <p>{{ $b->caption }}</p>
              </div>
            </div>
            <time class="eyebrow eyebrow--dark" datetime="{{ $b->tanggal->toDateString() }}">
              {{ $b->tanggal->format('F d, Y') }}
            </time>
            <h3 class="serif">{{ $b->judul }}</h3>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endif