@if ($produkBergerak->isNotEmpty())
  <section class="product-ticker" aria-label="Featured products">
    <div class="product-ticker__viewport" data-product-ticker
         style="--product-ticker-duration: {{ max(24, $produkBergerak->count() * 5) }}s">
      <div class="product-ticker__track" data-product-ticker-track>
        <div class="product-ticker__group">
          @foreach ($produkBergerak as $p)
            <a class="product-ticker__item" href="{{ route('products.show', $p) }}" data-product-id="{{ $p->id }}">
              <img src="{{ $p->gambar_url }}" alt="" loading="lazy" width="400" height="300">
              <span class="product-ticker__title">{{ $p->nama }}</span>
              <span class="product-ticker__explore">Explore</span>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </section>
@endif