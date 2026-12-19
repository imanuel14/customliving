<section id="news" class="news">
  <div class="container">
    <p class="eyebrow">Journal &amp; Projects</p>
    <div class="news__head"><h2 class="h2">Latest News</h2><span class="muted small">Custom Living Always Update</span></div>
    <div class="grid">
      @foreach ($berita as $b)
        <article class="news-card">
          <div class="news-card__img">
            <img src="{{ asset('images/berita/'.$b->gambar) }}" alt="{{ $b->judul }}" loading="lazy">
            <div class="news-card__cap">
              <span class="tag">{{ $b->tanggal->format('d F Y') }}</span>
              <p>{{ $b->caption }}</p>
            </div>
          </div>
          <time class="eyebrow eyebrow--dark">{{ $b->tanggal->format('F d, Y') }}</time>
          <h3 class="serif">{{ $b->judul }}</h3>
        </article>
      @endforeach
    </div>
  </div>
</section>