@extends('layouts.app')

@section('title', 'Bidang Keahlian – Pusat Studi Transportasi Andalas')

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
            color: gray;
            font-size: 14px;
        }

        /* SECTION UTAMA */
        .section-container {
            max-width: 1100px;
            margin: 60px auto;
            text-align: center;
        }

        .section-title {
            background-color: #003366;
            color: white;
            padding: 18px 28px;
            font-size: 22px;
            font-weight: bold;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            margin-bottom: 45px;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .card-keahlian {
            background: #fff;
            border: 2px solid #003366;
            border-radius: 15px;
            padding: 25px 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
            transition: 0.25s;
            text-align: left;
        }

        .card-keahlian:hover {
            transform: translateY(-6px);
        }

        .card-keahlian h3 {
            color: #003366;
            font-size: 20px;
            margin-bottom: 15px;
            text-align: center;
        }

        .card-keahlian ul {
            list-style: none;
            padding: 0;
        }

        .card-keahlian li {
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
            color: #444;
        }

        .card-keahlian li::before {
            content: "✔";
            position: absolute;
            left: 0;
            color: #006699;
        }
    </style>
    <br>
    <div class="container py-5 mt-5">

        <div class="header">
            <a href="{{ url('/') }}">Beranda ></a>
            <span>BIDANG KEAHLIAN</span>
        </div>

        <div class="title-section mb-5">
            <h1>BIDANG KEAHLIAN</h1>
            <div class="date">04 Agustus 2025, 14:00 | Admin</div>
        </div>

        <div class="section-container">

            <div class="section-title">
                Klasifikasi Bidang Keahlian PUSTRANS UNAND
            </div>

            <div class="grid-container">

                <div class="card-keahlian">
                    <h3>Transportasi Perkotaan & Infrastruktur</h3>
                    <ul>
                        <li>Perencanaan Infrastruktur Transportasi</li>
                        <li>Manajemen Lalu Lintas</li>
                        <li>Transportasi Publik & Komunitas</li>
                    </ul>
                </div>

                <div class="card-keahlian">
                    <h3>Transportasi Berkelanjutan & Kebijakan</h3>
                    <ul>
                        <li>Transportasi Berkelanjutan</li>
                        <li>Kebijakan & Regulasi Transportasi</li>
                    </ul>
                </div>

                <div class="card-keahlian">
                    <h3>Riset & Teknologi</h3>
                    <ul>
                        <li>Analisis Data Transportasi</li>
                        <li>Teknologi Transportasi</li>
                    </ul>
                </div>

            </div>

        </div>

    </div>

@endsection
