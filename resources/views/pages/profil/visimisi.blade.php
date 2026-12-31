@extends('layouts.app')

@section('title', 'Visi-Misi & Tujuan – Pusat Studi Transportasi Andalas')

@section('content')

    <style>
        .header {
            border-bottom: 2px solid #1B2C47;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        .title-section h1 {
            font-size: 2.7rem;
            font-weight: 700;
        }

        .date {
            color: #6c757d;
            font-size: 14px;
        }

        .content {
            font-family: Arial, sans-serif;
            text-align: justify;
            line-height: 1.8;
        }

        .section-title {
            color: #1B2C47;
            font-weight: 700;
            margin-top: 25px;
            margin-bottom: 10px;
            border-left: 5px solid #1B2C47;
            padding-left: 10px;
        }

        .custom-list {
            margin-left: 25px;
        }
    </style>
    <BR>
    <div class="container py-5 mt-5">

        <div class="header">
            <a href="{{ url('/') }}">Beranda ></a>
            <span>Visi-Misi & Tujuan</span>
        </div>


        <div class="title-section mb-4">
            <h1>Visi-Misi & Tujuan</h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <div class="content">

            {{-- VISI --}}
            <h5 class="section-title">VISI</h5>
            <p>
                Visi PUSTRANS adalah menjadi Pusat Transportasi yang bereputasi dan menjadi
                rujukan bagi pengembangan transportasi regional dan nasional pada tahun 2030.
            </p>

            {{-- MISI --}}
            <h5 class="section-title">MISI</h5>
            <p>
                Untuk mencapai visi organisasi, maka PUSTRANS memiliki misi sebagai berikut:
            </p>

            <ol class="custom-list">
                <li>
                    Mendayagunakan kapasitas sumber daya penelitian dengan memaksimalkan kemampuan
                    dan pemahaman melalui pendekatan inter maupun multidisiplin.
                </li>
                <li>
                    Meningkatkan profesionalisme para peneliti untuk memaksimalkan hasil penelitian
                    bagi kepentingan stakeholder.
                </li>
                <li>
                    Mendukung pengembangan universitas sebagai lembaga berbasis penelitian multidisiplin.
                </li>
            </ol>

            <p>
                Pemerintah dan para stakeholder memegang peran penting dalam penyelenggaraan
                transportasi sebagai pelayanan mobilitas global. Penanganan yang efisien akan
                meningkatkan citra negara serta kesejahteraan masyarakat.
            </p>

            {{-- TUJUAN --}}
            <h5 class="section-title">TUJUAN</h5>
            <p>Tujuan pendirian Pusat Transportasi ini adalah:</p>

            <ol class="custom-list">
                <li>
                    Mengembangkan penelitian transportasi serta mempublikasikan hasilnya
                    dalam bentuk publikasi ilmiah.
                </li>
                <li>
                    Melaksanakan Tridharma Perguruan Tinggi dalam bidang penelitian,
                    pendidikan, dan pengabdian kepada masyarakat.
                </li>
                <li>
                    Melaksanakan kerja sama antar lembaga baik di dalam maupun luar negeri.
                </li>
                <li>
                    Menyelenggarakan seminar, workshop, pelatihan, dan Focus Group Discussion.
                </li>
                <li>
                    Menjadi pusat informasi data transportasi wilayah regional.
                </li>
            </ol>

        </div>

    </div>
    <Br>

@endsection
