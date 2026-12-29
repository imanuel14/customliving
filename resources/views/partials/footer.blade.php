@php
  // Username boleh diketik dengan atau tanpa "@"
  $ig    = ltrim((string) pengaturan('instagram'), '@');
  $tt    = ltrim((string) pengaturan('tiktok'), '@');
  $email = pengaturan('email');
@endphp

<footer class="footer">
  <div class="container footer__grid">

    <div class="footer__brand">
      <img src="{{ gambar_url(pengaturan('logo'), 'images/logo.png') }}" alt="Custom Living" height="60">
      <p class="muted">{{ pengaturan('footer_deskripsi') }}</p>

      <ul class="footer__info">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
          </svg>
          <span>{!! nl2br(e(pengaturan('alamat'))) !!}</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
          </svg>
          <span>{{ pengaturan('jam') }}</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
          </svg>
          <a href="mailto:{{ $email }}">{{ $email }}</a>
        </li>
      </ul>
    </div>

    <nav aria-label="Footer">
      <h4 class="eyebrow eyebrow--dark">Navigation</h4>
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('home') }}#about">About Us</a>
      <a href="{{ route('custom-project') }}">Custom Project</a>
      <a href="{{ route('collection') }}">Collection</a>
      <a href="{{ route('material') }}">Material</a>
      <a href="{{ route('home') }}#contact">Contact Us</a>
    </nav>

    <div>
      <h4 class="eyebrow eyebrow--dark">Connect &amp; Consult</h4>
      <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer">
        WhatsApp ({{ pengaturan('whatsapp_tampil') }})</a>
      <a href="https://instagram.com/{{ rawurlencode($ig) }}" target="_blank" rel="noopener noreferrer">
        Instagram ({{ '@' . $ig }})</a>
      <a href="https://tiktok.com/{{ '@' . rawurlencode($tt) }}" target="_blank" rel="noopener noreferrer">
        TikTok ({{ '@' . $tt }})</a>
    </div>
  </div>

  <div class="container footer__bottom">
    <span class="small">© {{ date('Y') }} Custom Living. All rights reserved.</span>
    <span class="mono small">{{ pengaturan('footer_tagline') }}</span>
  </div>
</footer>