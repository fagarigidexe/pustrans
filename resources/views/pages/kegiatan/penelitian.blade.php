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

        .main-content ol {
            padding-left: 20px;
        }

        .main-content li {
            margin-bottom: 10px;
        }
    </style>
    <br>
    <div class="container py-5">

        {{-- Header Navigasi --}}
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">PENELITIAN</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-4">
            <h1><strong>PENELITIAN</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <main>
            <section class="main-content">

                <h4>Program Kerja Tahun 2021</h4>
                <ol>
                    <li>Dua (2) kali Webinar Transportasi: Transportasi Darat; Transportasi Laut; Transportasi Udara dan
                        Perkeretaapian</li>
                    <li>Satu Penelitian Bersama</li>
                    <li>Dua kali Pelatihan Transportasi: Perencanaan Transportasi, Pengelolaan Angkutan Umum, Manajemen Lalu
                        Lintas, Analisa Kelayakan Proyek Transportasi.</li>
                    <li>Dua kali Pengabdian Masyarakat berupa Sosialisasi Keselamatan Transportasi:
                        Tinjauan Psikologi Transportasi dan Newsletter dan Sosial Media.
                    </li>
                </ol>

                <h4>Program Kerja Tahun 2022</h4>
                <ol>
                    <li>Webinar Transportasi: Transportasi Darat; Transportasi Laut; Transportasi Udara</li>
                    <li>Penelitian Bersama</li>
                    <li>Sosialisasi Keselamatan Transportasi: Kesetaraan Gender dalam Transportasi</li>
                    <li>Dua kali Pelatihan Transportasi: Perencanaan Transportasi, Pengelolaan Angkutan Umum, Manajemen Lalu
                        Lintas, Analisa Kelayakan Proyek Transportasi.</li>
                    <li>Dua kali Pengabdian Masyarakat berupa Sosialisasi Keselamatan Transportasi:
                        Tinjauan Psikologi Transportasi dan Newsletter dan Sosial Media.
                    </li>
                    <li>Penerbitan Jurnal Internasional</li>
                    <li>Penyampaian Usulan Program Pascasarjana Transportasi</li>
                </ol>

                <h4>Program Kerja Tahun 2023</h4>
                <ol>
                    <li>Dua kali Webinar Transportasi: Transportasi Darat; Transportasi Laut; Transportasi Udara dan
                        Perkeretaapian.</li>
                    <li>Dua kali Pelatihan Transportasi: Perencanaan Transportasi, Pengelolaan Angkutan Umum.</li>
                    <li>Dua kali Pengabdian Masyarakat berupa Sosialisasi Keselamatan Transportasi:
                        Bersepeda secara Aman dan Selamat; dan Newsletter dan Sosial Media.
                    </li>
                    <li>Pengoperasian Program Magister Transportasi</li>
                </ol>

            </section>
        </main>

    </div>
@endsection
