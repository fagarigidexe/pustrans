<!DOCTYPE html>
<html lang="id">

<head>
    <title>Pusat Transportasi | Andalas</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="32x32" href="https://pustrans.vercel.app/img/Logo_Unand.png?v=5">
    <link rel="icon" type="image/png" sizes="32x32" href="https://pustrans.vercel.app/img/Logo_Unand.png?v=5">

    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">

<style id="pustrans-vercel-final-lock">
  :root {
    --pt-dark: #071e3d;
    --pt-light-blue: #1d5fa7;
    --pt-accent: #7cc4ff;
  }
  html, body { overflow-x: hidden !important; max-width: 100vw !important; }

  /* Topbar dark biru terpisah di atas */
  #header .topbar {
    background-color: var(--pt-dark) !important;
    border: none !important;
    min-height: 36px !important;
    margin: 0 !important;
  }

  /* Bar utama header: biru muda */
  header, #header, nav.navbar, .navbar {
    position: relative !important;
    z-index: 999 !important;
    background-color: var(--pt-light-blue) !important;
    border: none !important;
    margin-bottom: 0 !important;
  }
  #header .container {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 16px !important;
    flex-wrap: nowrap !important;
  }
  #header .container::before,
  #header .container::after,
  .navbar-header::before,
  .navbar-header::after,
  #navbar::before,
  #navbar::after { display: none !important; content: none !important; }
  .navbar-header {
    display: flex !important;
    align-items: center !important;
    float: none !important;
    width: auto !important;
    margin: 0 !important;
  }
  .navbar-brand {
    display: inline-flex !important;
    align-items: center !important;
    gap: 10px !important;
    float: none !important;
    height: auto !important;
    padding: 8px 0 !important;
    margin: 0 !important;
    visibility: visible !important;
    opacity: 1 !important;
    color: #ffffff !important;
    background-color: transparent !important;
    text-decoration: none !important;
  }
  .navbar-brand img {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
    height: 42px !important;
    width: auto !important;
    max-width: none !important;
    flex: 0 0 auto !important;
    object-fit: contain !important;
    margin-right: 4px !important;
  }
  .navbar-brand span {
    display: inline-block !important;
    font-size: 13px !important;
    line-height: 1.25 !important;
    font-weight: 600 !important;
    color: #ffffff !important;
    white-space: nowrap !important;
  }
  #navbar.navbar-collapse {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    flex: 1 1 auto !important;
    width: auto !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
  }
  #menu-menu-utama.nav.navbar-nav {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 6px !important;
    float: none !important;
    margin: 0 !important;
  }
  #menu-menu-utama > li > a {
    color: #ffffff !important;
    background-color: transparent !important;
    white-space: nowrap !important;
    padding: 9px 13px !important;
    border-radius: 6px !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
  }
  #menu-menu-utama > li > a:hover,
  #menu-menu-utama > li > a:focus,
  #menu-menu-utama > li.active > a,
  #menu-menu-utama > li.open > a,
  #menu-menu-utama > li.current-menu-ancestor > a {
    background-color: rgba(255, 255, 255, 0.16) !important;
    color: #e6f4ff !important;
    box-shadow: inset 0 -2px 0 var(--pt-accent) !important;
  }
  .navbar-toggle {
    display: none !important;
    border-color: rgba(255, 255, 255, 0.45) !important;
    background-color: rgba(7, 30, 61, 0.25) !important;
    margin: 0 !important;
    border-radius: 6px !important;
  }
  .navbar-toggle .icon-bar { background-color: #ffffff !important; }

  main { position: relative !important; z-index: 1 !important; clear: both !important; display: block !important; width: 100% !important; }
  .swiper, .swiper-container { width: 100% !important; max-width: 100% !important; overflow: hidden !important; position: relative !important; }
  .swiper-button-prev, .swiper-button-next { color: #ffffff !important; background: rgba(7, 30, 61, 0.65); width: 36px; height: 36px; border-radius: 999px; }
  .swiper-button-prev::after, .swiper-button-next::after { font-size: 15px !important; font-weight: 700; }

  /* Footer: bagian utama biru muda, copyright bawah dark biru */
  footer, .footer {
    position: relative !important;
    z-index: 10 !important;
    clear: both !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    background-color: var(--pt-light-blue) !important;
    color: #ffffff !important;
  }
  .footer-container { background-color: transparent !important; color: #ffffff !important; }
  .footer-copyright {
    background-color: var(--pt-dark) !important;
    color: #ffffff !important;
  }
  .footer-copyright .container {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 12px !important;
  }
  .footer-copyright a,
  .footer-copyright .a-navbar {
    color: #ffffff !important;
    text-decoration: none !important;
    transition: color 0.2s ease !important;
  }
  .footer-copyright a:hover,
  .footer-copyright .a-navbar:hover { color: var(--pt-accent) !important; }

  @media (max-width: 991px) {
    #header .container { flex-wrap: wrap !important; }
    .navbar-toggle { display: inline-flex !important; flex-direction: column; justify-content: center; gap: 4px; padding: 8px 10px !important; }
    #navbar.navbar-collapse.collapse:not(.in):not(.show) { display: none !important; }
    #navbar.navbar-collapse.in,
    #navbar.navbar-collapse.show {
      display: block !important;
      width: 100% !important;
      flex: 0 0 100% !important;
      padding-top: 8px !important;
    }
    #menu-menu-utama.nav.navbar-nav { flex-direction: column !important; align-items: flex-start !important; gap: 4px !important; }
    #menu-menu-utama > li { width: 100% !important; }
    .custom-slide { flex-direction: column !important; }
    .navbar-brand span { white-space: normal !important; }
  }
</style>
</head>

<body>

    @include('layouts.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
</body>

</html>
