<a class="card" href="{{ $p->wa_link }}" target="_blank" rel="noopener">
  <div class="card__img">
    <span class="badge badge--{{ $p->status }}">{{ $p->status_label }}</span>
    <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy" width="800" height="600">
  </div>
  <div class="card__body">
    <div class="card__meta"><span class="eyebrow">{{ $p->kategori->nama }}</span><span class="mono small">ID #{{ $p->id }}</span></div>
    <h3>{{ $p->nama }}</h3>
    <p class="muted">{{ $p->bahan }}</p>
    <p class="mono small">{{ $p->dimensi }}</p>
  </div>
</a>