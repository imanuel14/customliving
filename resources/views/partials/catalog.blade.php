<section id="catalog" class="catalog">
  <div class="container">
    <p class="eyebrow">Live Inventory Catalog</p>
    <h2 class="h2">Explore Our Teak Collection</h2>
    <p class="muted">Filter by category to check Ready Stock availability or Pre-Order workshop production schedules directly from our catalog.</p>

    <div class="filter">
      <div class="chips">
        <a href="{{ route('home') }}#catalog" class="chip {{ !$aktif ? 'is-active' : '' }}">All</a>
        @foreach ($kategori as $k)
          <a href="{{ route('home', ['kategori' => $k->slug]) }}#catalog"
             class="chip {{ $aktif === $k->slug ? 'is-active' : '' }}">{{ $k->nama }}</a>
        @endforeach
      </div>
      <span class="mono small">Showing {{ $produk->count() }} pieces</span>
    </div>

    <div class="grid">
      @forelse ($produk as $p)
        @include('partials.product-card', ['p' => $p])
      @empty
        <p class="muted">No products in this category yet.</p>
      @endforelse
    </div>
  </div>
</section>