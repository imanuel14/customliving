<section id="about" class="about">
  <div class="container about__grid">
    <div>
      <p class="eyebrow">About Us</p>
      <h2 class="h2">Crafted in Jepara<br>for Modern Living</h2>
      <p class="muted">Custom Living pairs three generations of Javanese joinery with clean, contemporary proportions. Every piece is made to order from sustainably sourced Perhutani teak for homes, villas, and hospitality spaces.</p>
      <div class="stats">
        <div><strong>3 Gen</strong><span>Jepara Atelier</span></div>
        <div><strong>100%</strong><span>Perhutani Teak</span></div>
        <div><strong>5 Years</strong><span>Wood Warranty</span></div>
      </div>
    </div>
    <ol class="points">
      @foreach ([
        ['Kiln-Dried Perhutani Teak', 'Grade-A solid teak seasoned to 10–12% moisture content to prevent warping across humid tropical climates.'],
        ['Bespoke Sizing & Finishes', 'Tailor dimensions, wood stains, and upholstery textiles directly with our Jepara workshop before production.'],
        ['5-Year Structural Warranty', 'Mortise-and-tenon joinery backed by a five-year structural guarantee and white-glove delivery across Java and Bali.'],
      ] as $n => [$judul, $isi])
        <li><span class="mono">0{{ $n + 1 }}</span><div><h3>{{ $judul }}</h3><p>{{ $isi }}</p></div></li>
      @endforeach
    </ol>
  </div>
</section>