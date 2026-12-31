@extends('layouts.app')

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

        .main-content h4 {
            margin-top: 30px;
            color: #1B2C47;
        }

        .main-content ul {
            padding-left: 20px;
        }

        .main-content li {
            margin-bottom: 10px;
        }

        .doc-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .doc-gallery img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
    </style>

    <br>

    <div class="container py-5">

        {{-- Header Navigasi --}}
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">SURVEI</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-4">
            <h1><strong>SURVEI</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <main>
            <section class="main-content">

                <h4>Kegiatan dan Dokumentasi</h4>

                <p>
                    Pada pertengahan tahun 2024, Pustrans mengadakan beberapa kegiatan kerjasama
                    dengan Pemerintah Provinsi Sumatera Barat, Pemerintah Kota Padang,
                    Ombudsman Sumatera Barat, dan MTI Sumatera Barat.
                </p>

                <h5>A. Penokohan, Pengenalan Kepakaran dan Pengabdian Keilmuan melalui Wawancara Media</h5>

                <p>
                    Pada periode Januari sampai Juli 2024, Pengurus Pustrans banyak terlibat
                    dalam wawancara dan siaran di Televisi, Radio, Media Cetak dan Media Elektronik.
                </p>

                <ul>
                    <li>Dialog Detak Sumbar di Padang TV (23 April 2024)</li>
                    <li>Antisipasi Kemacetan Jalur Mudik (2 April 2024)</li>
                    <li>Dialog Detak Sumbar</li>
                    <li>Lebaran Ceria, Zero Kecelakaan Lalu Lintas</li>
                    <li>Tinjauan Lapangan Kesiapan Mudik 2024</li>
                    <li>Siaran TVRI Sumatera Barat tentang Transportasi Mudik</li>
                    <li>Percepatan Penanganan Bencana di Sumbar</li>
                </ul>

                <h5>B. Kerjasama dengan UiTM</h5>

                <p>
                    Ketua Pustrans diundang sebagai <em>Keynote Speaker</em>
                    pada konferensi internasional.
                </p>

                {{-- Dokumentasi Foto --}}
                <div class="doc-gallery">
                    <img src="{{ asset('assets/img/doc1.jpg') }}" alt="">
                    <img src="{{ asset('assets/img/doc2.jpg') }}" alt="">
                    <img src="{{ asset('assets/img/doc3.jpg') }}" alt="">
                </div>

            </section>
        </main>

    </div>
@endsection
