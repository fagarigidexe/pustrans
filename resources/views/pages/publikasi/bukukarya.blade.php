@extends('layouts.app')

@section('title', 'BUKU KARYA – Pusat Studi Transportasi Andalas')

@section('content')

    <style>
        .content p {
            font-family: Arial, sans-serif;
        }

        .header {
            border-bottom: 2px solid #1B2C47;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .date {
            color: gray;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .title-section h1 {
            font-size: 3rem;
        }

        .list-group-item strong {
            color: #000;
        }
    </style>
    <br>

    <div class="container py-5">

        <!-- Header Navigasi -->
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">BUKU KARYA</span>
        </div>

        <!-- Judul dan Tanggal -->
        <div class="title-section mb-4">
            <h1><strong>BUKU KARYA</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

    </div>

    <main>
        <section class="py-5" style="font-family: 'Cinzel', serif; background-color:#fff;">
            <div class="container">
                <div class="row g-5 justify-content-center align-items-start">

                    <br>

                    <!-- Buku 1 -->
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('img/transformasi.png') }}" alt="Buku 1" class="img-fluid shadow rounded mb-4"
                            style="max-height: 400px;">

                        <h5 class="fw-bold text-start" style="color:#0d4e8c;">
                            Buku 1: WEBINAR TRANSPORT AND SOCIETY
                        </h5>

                        <hr class="mt-1 mb-3" style="border: 2px solid #f47c20; width: 80px; opacity:1;">

                        <p class="text-start" style="font-size: 14px;">
                            <b>Penulis:</b> Departemen Teknik Sipil
                            Pusat Transportasi Universitas Andalas
                            bekerja sama dengan MTI dan MASKA Provinsi Sumatera Barat Precent
                        </p>
                    </div>

                    <!-- Buku 2 -->
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('img/transformasi2.png') }}" alt="Buku 2" class="img-fluid shadow rounded mb-4"
                            style="max-height: 400px;">

                        <h5 class="fw-bold text-start" style="color:#0d4e8c;">
                            Buku 2: FUTURE MOBILITY
                        </h5>

                        <hr class="mt-1 mb-3" style="border: 2px solid #f47c20; width: 80px; opacity:1;">

                        <p class="text-start" style="font-size: 14px;">
                            <b>Penulis:</b> Departemen Teknik Sipil
                            Pusat Transportasi Universitas Andalas
                            bekerja sama dengan MTI dan MASKA Provinsi Sumatera Barat Precent
                        </p>
                    </div>

                    <br>

                    <!-- Buku 3 -->
                    <div class="col-md-6 text-center">
                        <img src="{{ asset('img/transformasi1.png') }}" alt="Buku 3" class="img-fluid shadow rounded mb-4"
                            style="max-height: 400px;">

                        <h5 class="fw-bold text-start" style="color:#0d4e8c;">
                            Buku 3: TRANSFORMASI PASCA KENAIKAN HARGA BBM BERSUBSIDI
                        </h5>

                        <hr class="mt-1 mb-3" style="border: 2px solid #f47c20; width: 80px; opacity:1;">

                        <p class="text-start" style="font-size: 14px;">
                            <b>Penulis:</b> Departemen Teknik Sipil
                            Pusat Transportasi Universitas Andalas
                            bekerja sama dengan MTI dan MASKA Provinsi Sumatera Barat Precent
                        </p>
                    </div>

                </div>
            </div>
        </section>
    </main>

@endsection
