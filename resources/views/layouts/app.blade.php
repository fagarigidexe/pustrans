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
  html, body { overflow-x: hidden !important; max-width: 100vw !important; }
  header, #header, #header .topbar, nav, .navbar { position: relative !important; z-index: 999 !important; background-color: var(--biru-tua, #0b2c5d) !important; }
  .navbar-header { display: flex !important; align-items: center !important; float: none !important; width: auto !important; }
  .navbar-brand { display: inline-flex !important; align-items: center !important; gap: 10px !important; float: none !important; height: auto !important; padding: 8px 0 !important; visibility: visible !important; opacity: 1 !important; color: #ffffff !important; background-color: var(--biru-tua, #0b2c5d) !important; text-decoration: none !important; }
  .navbar-brand img { display: inline-block !important; visibility: visible !important; opacity: 1 !important; height: 44px !important; width: auto !important; max-width: none !important; flex: 0 0 auto !important; object-fit: contain !important; }
  .navbar-brand span { display: inline-block !important; font-size: 13px !important; line-height: 1.25 !important; font-weight: 600 !important; color: #ffffff !important; white-space: nowrap !important; }
  main { position: relative !important; z-index: 1 !important; clear: both !important; display: block !important; width: 100% !important; }
  .swiper, .swiper-container { width: 100% !important; max-width: 100% !important; overflow: hidden !important; position: relative !important; }
  .swiper-wrapper { display: flex !important; align-items: stretch !important; }
  .swiper-slide { flex: 0 0 100% !important; width: 100% !important; max-width: 100% !important; height: auto !important; display: flex !important; }
  .custom-slide { display: flex !important; align-items: stretch !important; width: 100% !important; min-height: 340px !important; height: auto !important; overflow: hidden !important; visibility: visible !important; opacity: 1 !important; }
  .slide-text { flex: 1 1 40% !important; min-width: 0 !important; }
  .slide-media { flex: 1 1 60% !important; min-width: 0 !important; overflow: hidden !important; }
  .slide-media img { width: 100% !important; height: 100% !important; max-height: 420px !important; object-fit: cover !important; display: block !important; }
  .webinar-section { position: relative !important; z-index: 1 !important; overflow: hidden !important; background-image: linear-gradient(135deg, #0b2c5d 0%, #13468f 100%) !important; }
  .webinar-section img, .webinar-section .webinar-img { max-height: 420px !important; max-width: 100% !important; width: auto !important; height: auto !important; object-fit: contain !important; }
  footer, .footer { position: relative !important; z-index: 10 !important; clear: both !important; display: block !important; visibility: visible !important; opacity: 1 !important; background-color: var(--biru-tua, #0b2c5d) !important; color: var(--putih, #ffffff) !important; }
  @media (max-width: 991px) {
    .custom-slide { flex-direction: column !important; }
    .slide-media img { max-height: 260px !important; }
    .navbar-brand span { display: inline-block !important; font-size: 13px !important; line-height: 1.25 !important; font-weight: 600 !important; color: #ffffff !important; white-space: nowrap !important; }
  }
  .swiper-button-prev, .swiper-button-next { color: #ffffff !important; background: rgba(11, 44, 93, 0.55); width: 36px; height: 36px; border-radius: 999px; }
  .swiper-button-prev::after, .swiper-button-next::after { font-size: 15px !important; font-weight: 700; }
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
