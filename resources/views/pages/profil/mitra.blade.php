@extends('layouts.app')

@section('title', 'Mitra – Pusat Studi Transportasi Andalas')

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

        /* SECTION MITRA */
        .section-container {
            max-width: 1100px;
            margin: 60px auto;
            text-align: center;
        }

        .section-title {
            background-color: #003366;
            color: #fff;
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
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .mitra-card {
            background: #fff;
            border: 2px solid #003366;
            border-radius: 15px;
            padding: 30px 20px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
            transition: 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            text-align: center;
        }

        .mitra-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 22px rgba(0, 0, 0, 0.15);
        }

        .mitra-card h3 {
            color: #003366;
            font-size: 18px;
            margin: 0;
            font-weight: 600;
        }
    </style>
    <br>
    <div class="container py-5 mt-5">

        <div class="header">
            <a href="{{ url('/') }}">Beranda ></a>
            <span>MITRA</span>
        </div>

        <div class="title-section mb-4">
            <h1>MITRA</h1>
            <div class="date">02 Agustus 2025, 10:53 | Admin</div>
        </div>

        <div class="section-container">

            <div class="section-title">
                Mitra & Partner PUSTRANS UNAND
            </div>

            <div class="grid-container">

                <div class="mitra-card">
                    <h3>Kementerian Perhubungan RI</h3>
                </div>

                <div class="mitra-card">
                    <h3>Pemerintah Daerah Sumbar / Kota Padang</h3>
                </div>

                <div class="mitra-card">
                    <h3>Universitas Andalas</h3>
                </div>

                <div class="mitra-card">
                    <h3>NGO / LSM Transportasi</h3>
                </div>

                <div class="mitra-card">
                    <h3>Perusahaan Transportasi<br>(DAMRI, Blue Bird, dll)</h3>
                </div>

                <div class="mitra-card">
                    <h3>Lembaga Donor Riset<br>(ADB, World Bank)</h3>
                </div>

                <div class="mitra-card">
                    <h3>Institusi Riset Internasional</h3>
                </div>

            </div>

        </div>

    </div>

@endsection
