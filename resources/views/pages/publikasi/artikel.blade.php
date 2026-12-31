@extends('layouts.app')

@section('title', 'ARTIKEL – Pusat Studi Transportasi Andalas')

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
            <span class="title">ARTIKEL</span>
        </div>

        <!-- Judul dan Tanggal -->
        <div class="title-section mb-4">
            <h1><strong>ARTIKEL</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

    </div>

    <main class="container pb-5">
        <h4>ARTIKEL POPULER</h4>

        <ul class="doc-list">
            <li>Dialog Detak Sumbar di Padang TV (23 April 2024)</li>
            <li>Antisipasi Kemacetan Jalur Mudik (2 April 2024)</li>
            <li>Dialog Detak Sumbar</li>
            <li>Lebaran Ceria, Zero Kecelakaan Lalu Lintas</li>
            <li>Tinjauan Lapangan Kesiapan Mudik 2024</li>
            <li>Siaran TVRI Sumatera Barat tentang Transportasi Mudik</li>
            <li>Percepatan Penanganan Bencana di Sumbar</li>
        </ul>
    </main>

@endsection
