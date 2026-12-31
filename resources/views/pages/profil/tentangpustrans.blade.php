@extends('layouts.app')

@section('title', 'Tentang PUSTRANS – Pusat Studi Transportasi Andalas')

@section('content')

    <style>
        .content p {
            font-family: Arial, sans-serif;
            text-align: justify;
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
            font-weight: bold;
        }

        .list-group-item strong {
            color: #000;
        }
    </style>
    <br>
    <div class="container py-5">


        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">Tentang PUSTRANS</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-4">
            <h1>Tentang PUSTRANS</h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>
        <br>
        {{-- Konten --}}
        <div class="content">

            <p>
                Transportasi mempunyai peran strategis dalam mendukung pembangunan dan integrasi nasional
                sebagai bagian dari upaya memajukan kesejahteraan umum sebagaimana diamanatkan oleh
                Undang-Undang Dasar Negara Republik Indonesia Tahun 1945. Oleh karena itu transportasi
                nasional harus dikembangkan potensi dan perannya untuk mewujudkan keamanan, keselamatan,
                ketertiban, dan kelancaran berlalu lintas dan Angkutan Jalan dalam rangka mendukung
                pembangunan ekonomi dan pengembangan wilayah. Apalagi dengan perkembangan ilmu
                pengetahuan dan teknologi saat in sangat memungkinkan untuk terus mengembangkan sistem
                transportasi yang lebih sesuai dengan kebutuhan.
            </p>

            <p>
                Tantangan pengembangan sistem transportasi pada masa yang akan datang akan semakin berat.
                Hal ini disebabkan oleh semakin terbatasnya lahan, sementara kebutuhan akan transportasi
                semakin tinggi. Akibatnya berbagai permasalahan transportasi telah semakin rumit seperti antara
                lain: meningkatnya tingkat kemacetan di hampir semua kota di Indonesia, tingginya angka
                kecelakaan, dan polusi udara dan suara yang semakin mengkhawatirkan.
            </p>
            <p>
                Pemecahan masalah transportasi membutuhkan keterlibatan berbagai bidang ilmu secara terintegrasi dan
                sistematis. Penelitian guna mendapatkan sistem transportasi yang lebih andal dan berkelanjutan sangat
                dibutuhkan dan perlu terus dikembangkan. Untuk memfasilitasi bertemunya ahli-ahli transportasi, dengan
                dukungan dari bidang lain seperti sosial, ekonomi, kesehatan, infrastruktur, hukum, dan lainnya, maka
                dibentuklah sebuah lembaga yang dinamakan <strong>Pusat Transportasi Universitas Andalas</strong> atau
                disingkat <strong>PUSTRANS UNAND</strong>.
            </p>

            <section class="mt-4">

                <h3 class="mb-3"><strong>Sejarah dan Pendirian</strong></h3>

                <p>
                    <strong>Pusat Transportasi (PUSTRANS)</strong> berada di bawah
                    Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)
                    Universitas Andalas. PUSTRANS didirikan pada tahun 2021 berdasarkan
                    <strong>SK Rektor Universitas Andalas
                        No. 303/UN.16.R/PT.01/KPT/2021</strong>
                    tertanggal <strong>4 Januari 2021</strong>.
                </p>

            </section>

        </div>

    </div>
    <br>
@endsection
