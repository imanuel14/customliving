<footer class="footer">
  <div class="container footer__grid">
    <div>
      <img src="{{ asset('images/logo.png') }}" alt="Custom Living" height="60">
      <p class="muted">Handcrafted solid teak furniture and bespoke interior pieces from Jepara for residential and hospitality spaces.</p>
      <p class="small">{!! nl2br(e(config('customliving.alamat'))) !!}</p>
      <p class="small">{{ config('customliving.jam') }}</p>
      <p class="small">{{ config('customliving.email') }}</p>
    </div>
    <div><h4 class="eyebrow eyebrow--dark">Navigation</h4>
      <a href="#home">Home</a><a href="#about">About Us</a><a href="#catalog">Teak Collection</a><a href="#news">Latest News</a></div>
    <div><h4 class="eyebrow eyebrow--dark">Connect &amp; Consult</h4>
      <a href="https://wa.me/{{ config('customliving.whatsapp') }}">WhatsApp (+62 812-3456-7890)</a>
      <a href="https://instagram.com/{{ config('customliving.instagram') }}">Instagram (@{{ config('customliving.instagram') }})</a>
      <a href="https://tiktok.com/@{{ config('customliving.tiktok') }}">TikTok (@{{ config('customliving.tiktok') }})</a></div>
  </div>
  <div class="container footer__bottom">
    <span class="small">© {{ date('Y') }} Custom Living. All rights reserved.</span>
    <span class="mono small">Jepara Craftsmanship • Jakarta Showroom</span>
  </div>
</footer>