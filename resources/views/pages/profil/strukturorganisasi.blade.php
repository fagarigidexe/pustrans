@extends('layouts.app')

@section('title', 'Struktur Organisasi – Pusat Studi Transportasi Andalas')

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

        /* CARD ORGANISASI */
        .org-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .org-card:hover {
            transform: translateY(-3px);
        }

        /* HEADER BIDANG */
        .org-title {
            background: #1B2C47;
            color: #fff;
            padding: 10px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            font-weight: 600;
        }

        /* TABEL ORGANISASI */
        .org-table {
            margin-bottom: 0;
        }

        .org-table td {
            padding: 10px 14px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .org-table td:first-child {
            width: 40%;
            font-weight: 600;
            color: #1B2C47;
        }

        .inti-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.07);
        }
    </style>
    <br>
    <div class="container py-5 mt-5">


        <div class="header">
            <a href="{{ url('/') }}">Beranda ></a>
            <span>Struktur Organisasi</span>
        </div>


        <div class="title-section mb-4">
            <h1>Struktur Organisasi</h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>


        <div class="row text-center mb-5">
            <div class="col-md-4 mb-3">
                <div class="inti-card">
                    <strong>Ketua</strong><br>
                    Yosritzal, Ph.D.
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="inti-card">
                    <strong>Sekretaris</strong><br>
                    Bayu Martanto Adji, Ph.D.
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="inti-card">
                    <strong>Bendahara</strong><br>
                    Elsa Eka Putra, Ph.D.
                </div>
            </div>
        </div>

        {{-- BIDANG --}}
        <div class="row">

            {{-- BIDANG 1 --}}
            <div class="col-md-6 mb-4">
                <div class="org-card">
                    <div class="org-title">
                        Bidang Penelitian, Pengembangan, dan Pengabdian Masyarakat
                    </div>

                    <table class="table org-table">
                        <tr>
                            <td>Koordinator</td>
                            <td>Purnawan, Ph.D.</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Mahdhivan Syafwan, Ph.D.</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Hendra Gunawan, MT.</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- BIDANG 2 --}}
            <div class="col-md-6 mb-4">
                <div class="org-card">
                    <div class="org-title">
                        Bidang Pelatihan, Workshop, Publikasi, dan Media
                    </div>

                    <table class="table org-table">
                        <tr>
                            <td>Koordinator</td>
                            <td>Dr. Jendrius</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Rizki Azis, Ph.D.</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Wempie Yuliane, MSE., MSi.</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Ir. Muhammad Aminsyah, M.T.</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- BIDANG 3 --}}
            <div class="col-md-6 mb-4">
                <div class="org-card">
                    <div class="org-title">
                        Bidang Pendidikan
                    </div>

                    <table class="table org-table">
                        <tr>
                            <td>Koordinator</td>
                            <td>Yossyafra, Ph.D.</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Nila Anggraeny, MSi., Psikolog</td>
                        </tr>
                        <tr>
                            <td>Anggota</td>
                            <td>Titi Kurniati, MT.</td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>

    </div>
    <br>
@endsection
