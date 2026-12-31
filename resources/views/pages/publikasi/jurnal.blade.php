@extends('layouts.app')

@section('title', 'Jurnal – Pusat Studi Transportasi Andalas')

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
            <span class="title">JURNAL</span>
        </div>

        <!-- Judul dan Tanggal -->
        <div class="title-section mb-4">
            <h1><strong>JURNAL</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

    </div>

    <main class="py-5" style="background-color:#fff; font-family: 'Cinzel', serif;">
        <div class="container">

            <br>

            <!-- Judul Section -->
            <h5>Tahun 2024</h5>

            <!-- Tabel Publikasi -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Judul</th>
                            <th style="width: 250px;">Penulis</th>
                            <th style="width: 350px;">Nama conference / jurnal / penerbit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>
                                <a href="https://journal.uib.ac.id/index.php/altasia" target="_blank">
                                    Transportasi Pasca Kenaikan Harga BBM Bersubsidi"
                                </a>
                            </td>
                            <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                            <td>Transportation and Society : Future Mobility"</td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>
                                <a href="#">
                                    Transportasi Pasca Kenaikan Harga BBM Bersubsidi"
                                </a>
                            </td>
                            <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                            <td>Transportation and Society : Future Mobility"</td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>
                                <a href="#">
                                    Transportasi Pasca Kenaikan Harga BBM Bersubsidi"
                                </a>
                            </td>
                            <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                            <td>Transportation and Society : Future Mobility"</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

@endsection
