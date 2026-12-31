<!DOCTYPE html>
<html lang="id">

<head>
    <title>Pusat Transportasi | Andalas</title>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type='image/x-icon' href="{{ asset('img/Logo_Unand.png') }}" />

    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">

<style id="pustrans-vercel-final-lock">
  html, body { overflow-x: hidden !important; max-width: 100vw !important; }
  header, nav, .navbar { position: relative !important; z-index: 999 !important; background: #ffffff !important; }
  .navbar img, nav img, header img { max-height: 48px !important; width: auto !important; max-width: 180px !important; object-fit: contain !important; }
  .webinar-section { position: relative !important; z-index: 1 !important; overflow: hidden !important; background-image: linear-gradient(135deg, #0b2c5d 0%, #13468f 100%) !important; }
  .webinar-section img, .webinar-section .webinar-img { max-height: 420px !important; max-width: 100% !important; width: auto !important; height: auto !important; object-fit: contain !important; }
  main img:not(.poster-webinar):not([class*="poster"]):not([alt*="poster"]):not([alt*="Poster"]) { max-width: 100% !important; max-height: 360px !important; width: auto !important; height: auto !important; object-fit: contain !important; }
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
