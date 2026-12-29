@php
  $menuCustomAktif   = request()->routeIs('custom-project*') || ($aktif ?? null) === 'custom-made';
  $menuMaterialAktif = $tampilkanMaterial ?? false;
  $menuCollectionAktif = request()->routeIs('collection');
@endphp

<header class="header">
  <div class="container header__in">
    <a href="{{ route('home') }}" class="logo">
      <img src="{{ gambar_url(pengaturan('logo'), 'images/logo.png') }}" alt="Custom Living" height="55">
    </a>

    <button class="burger" type="button" aria-label="Buka menu"
            aria-expanded="false" aria-controls="menu-utama">☰</button>

    <nav class="nav" id="menu-utama" aria-label="Menu utama">
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('home') }}#about">About Us</a>
      <a href="{{ route('custom-project') }}"
         @class(['is-active' => $menuCustomAktif])
         @if ($menuCustomAktif) aria-current="true" @endif>Custom Project</a>
      <a href="{{ route('collection') }}"
         @class(['is-active' => $menuCollectionAktif])
         @if ($menuCollectionAktif) aria-current="true" @endif>Collection</a>
      <a href="{{ route('material') }}"
         @class(['is-active' => $menuMaterialAktif])
         @if ($menuMaterialAktif) aria-current="true" @endif>Material</a>
      <a href="{{ route('home') }}#contact">Contact Us</a>
    </nav>

    <a class="header__cta" href="{{ route('home') }}#contact">Start Your Project <span aria-hidden="true">↗</span></a>
  </div>
</header>