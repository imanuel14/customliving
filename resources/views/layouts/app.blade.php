<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', pengaturan('meta_title'))</title>
  <meta name="description" content="@yield('meta_description', pengaturan('meta_description'))">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Custom Living">
  <meta property="og:title" content="@yield('title', pengaturan('meta_title'))">
  <meta property="og:description" content="@yield('meta_description', pengaturan('meta_description'))">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta name="theme-color" content="#fcf9f3">
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400;1,500&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400&family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&display=swap"
    rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="{{ asset('css/customliving.css') }}">
</head>

<body>
  @if (session('admin_logout_success'))
    <div class="site-toast" role="status" aria-live="polite" data-toast>
      <span>{{ session('admin_logout_success') }}</span>
      <button type="button" data-toast-dismiss aria-label="Tutup notifikasi">×</button>
    </div>
  @endif

  @yield('content')
  <script src="{{ asset('js/customliving.js') }}" defer></script>
  @vite('resources/js/customliving-motion.js')
</body>

</html>