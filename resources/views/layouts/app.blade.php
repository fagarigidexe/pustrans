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
    --pt-dark: #0b3b28;
    --pt-light-blue: #1b6b4a;
    --pt-accent: #7ce0b3;
  }
  html, body { overflow-x: hidden !important; max-width: 100vw !important; }

  /* Topbar dark hijau terpisah di atas */
          #header .topbar { background-color: var(--pt-dark) !important; border: none !important; min-height: 36px !important; height: 36px !important; margin: 0 !important; padding: 0 20px !important; display: flex !important; align-items: center !important; justify-content: flex-start !important; width: 100% !important; }
  #header .topbar-inner { width: 100% !important; max-width: 100% !important; display: flex !important; justify-content: flex-start !important; align-items: center !important; padding: 0 !important; margin: 0 !important; }
  #header .topbar-login { color: #ffffff !important; font-size: 11.5px !important; font-weight: 600 !important; letter-spacing: 0.06em !important; text-decoration: none !important; padding: 3px 10px !important; border-radius: 4px !important; margin-right: auto !important; margin-left: 0 !important; transition: background-color 0.2s ease, color 0.2s ease !important; }
  #header .topbar-login:hover,
  #header .topbar-login:focus {
    background-color: rgba(255, 255, 255, 0.14) !important;
    color: var(--pt-accent) !important;
  }

  

  

  

  /* Bar utama header: hijau seidentitas, lebih lega atas-bawah */
  header, #header, nav.navbar, .navbar {
    position: relative !important;
    z-index: 999 !important;
    background-color: var(--pt-light-blue) !important;
    border: none !important;
    margin-bottom: 0 !important;
  }
  #header .container { display: flex !important; align-items: center !important; justify-content: space-between !important; gap: 20px !important; flex-wrap: nowrap !important; padding-top: 18px !important; padding-bottom: 18px !important; min-height: 92px !important; }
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
    height: 46px !important;
    width: auto !important;
    max-width: none !important;
    flex: 0 0 auto !important;
    object-fit: contain !important;
    margin-right: 4px !important;
  }
  .navbar-brand span {
    display: inline-block !important;
    font-size: 13.5px !important;
    line-height: 1.3 !important;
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
    gap: 8px !important;
    float: none !important;
    margin: 0 !important;
  }
  #menu-menu-utama > li > a { color: #ffffff !important; background-color: transparent !important; white-space: nowrap !important; padding: 15px 16px !important; border-radius: 7px !important; transition: background-color 0.2s ease, color 0.2s ease !important; }
  #menu-menu-utama > li > a:hover,
  #menu-menu-utama > li > a:focus,
  #menu-menu-utama > li.active > a,
  #menu-menu-utama > li.open > a,
  #menu-menu-utama > li.current-menu-ancestor > a {
    background-color: rgba(255, 255, 255, 0.16) !important;
    color: #eafff5 !important;
    box-shadow: inset 0 -2px 0 var(--pt-accent) !important;
  }
  .navbar-toggle {
    display: none !important;
    border-color: rgba(255, 255, 255, 0.45) !important;
    background-color: rgba(11, 59, 40, 0.35) !important;
    margin: 0 !important;
    border-radius: 6px !important;
  }
  .navbar-toggle .icon-bar { background-color: #ffffff !important; }

  main { position: relative !important; z-index: 1 !important; clear: both !important; display: block !important; width: 100% !important; }
  .swiper, .swiper-container { width: 100% !important; max-width: 100% !important; overflow: hidden !important; position: relative !important; }
  .swiper-button-prev, .swiper-button-next { color: #ffffff !important; background: rgba(11, 59, 40, 0.72); width: 36px; height: 36px; border-radius: 999px; }
  .swiper-button-prev::after, .swiper-button-next::after { font-size: 15px !important; font-weight: 700; }

  /* Footer: bagian utama hijau seidentitas (lebih lega), copyright bawah dark hijau */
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
  .footer-container {
    background-color: transparent !important;
    color: #ffffff !important;
    padding-top: 40px !important;
    padding-bottom: 40px !important;
  }
  .footer-copyright { background-color: var(--pt-dark) !important; color: #ffffff !important; min-height: 36px !important; height: 36px !important; padding: 0 !important; display: flex !important; align-items: center !important; }
        .footer-copyright .container,
  .footer-bottom-bar {
    display: flex !important;
    justify-content: flex-start !important;
    align-items: center !important;
  }
  .footer-brand-copy {
    text-align: left !important;
    white-space: nowrap !important;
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
    #header .container { display: flex !important; align-items: center !important; justify-content: space-between !important; gap: 20px !important; flex-wrap: nowrap !important; padding-top: 18px !important; padding-bottom: 18px !important; min-height: 92px !important; }
    .navbar-toggle { display: inline-flex !important; flex-direction: column; justify-content: center; gap: 4px; padding: 9px 11px !important; }
    #navbar.navbar-collapse.collapse:not(.in):not(.show) { display: none !important; }
    #navbar.navbar-collapse.in,
    #navbar.navbar-collapse.show {
      display: block !important;
      width: 100% !important;
      flex: 0 0 100% !important;
      padding-top: 10px !important;
    }
    #menu-menu-utama.nav.navbar-nav { flex-direction: column !important; align-items: flex-start !important; gap: 4px !important; }
    #menu-menu-utama > li { width: 100% !important; }
    .custom-slide { flex-direction: column !important; }
    .navbar-brand span { white-space: normal !important; }
  }

  .custom-slide,
  .swiper-slide .slide-content,
  .swiper-slide .slide-caption,
  .swiper-slide [class*="overlay"],
  .swiper-slide [class*="caption"],
  .slide-text-box,
  .hero-caption {
    background-color: var(--pt-dark) !important;
    background: linear-gradient(135deg, rgba(11, 59, 40, 0.96) 0%, rgba(27, 107, 74, 0.92) 100%) !important;
    color: #ffffff !important;
  }
  .swiper-slide h1, .swiper-slide h2, .swiper-slide h3, .swiper-slide p, .swiper-slide span,
  .custom-slide h1, .custom-slide h2, .custom-slide h3, .custom-slide p {
    color: #ffffff !important;
    background: transparent !important;
  }
  .swiper-slide a[href],
  .custom-slide a[href],
  .btn-selengkapnya,
  .read-more {
    background-color: var(--pt-light-blue) !important;
    color: #ffffff !important;
    border: 1px solid var(--pt-accent) !important;
    border-radius: 6px !important;
    padding: 8px 14px !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: background-color 0.2s ease, color 0.2s ease !important;
  }
  .swiper-slide a[href]:hover,
  .custom-slide a[href]:hover {
    background-color: var(--pt-accent) !important;
    color: var(--pt-dark) !important;
  }

  .webinar,
  #webinar,
  .webinar-section,
  .webinar-banner,
  .webinar-bg,
  [class*="webinar"] {
    background-color: var(--pt-light-blue) !important;
    background-image: linear-gradient(135deg, var(--pt-light-blue) 0%, #248059 100%) !important;
    color: #ffffff !important;
  }
</style>
    <link rel="stylesheet" href="{{ asset('css/pustrans-polish.css') }}">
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
