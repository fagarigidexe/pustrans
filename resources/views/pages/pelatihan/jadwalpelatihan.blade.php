@extends('layouts.app')

@section('title', 'Jadwal Pelatihan – Pusat Studi Transportasi Andalas')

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
            <span class="title">Jadwal Pelatihan</span>
        </div>

        <!-- Judul dan Tanggal -->
        <div class="title-section mb-4">
            <h1><strong>Jadwal Pelatihan</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <section class="py-5" style="font-family: 'Cinzel', serif;">
            <div>
                <h5 class="fw-bold mb-3">Tahun 2025</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="text-start">Nama Diklat</th>
                                <th colspan="4">Januari</th>
                                <th colspan="4">Februari</th>
                                <th colspan="4">Maret</th>
                                <th colspan="4">April</th>
                                <th colspan="4">Mei</th>
                                <th colspan="4">Juni</th>
                                <th colspan="4">Juli</th>
                                <th colspan="4">Agustus</th>
                                <th colspan="4">September</th>
                                <th colspan="4">Oktober</th>
                                <th colspan="4">November</th>
                                <th colspan="4">Desember</th>
                            </tr>
                            <tr>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start">Perencanaan dan Pemodelan Transportasi</td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">17-22</td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">5-8</td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">28-31</td>
                                <td colspan="1">1-4</td>
                                <td colspan="3"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">3-6</td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="text-start">Dasar-Dasar Angkutan Barang</td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">28-30</td>
                                <td colspan="4"></td>
                                <td colspan="1">1-3</td>
                                <td colspan="3"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">13-15</td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                            </tr>
                            <tr>
                                <td class="text-start">Managing Distribution</td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">7-10</td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="4"></td>
                                <td colspan="1"></td>
                                <td colspan="3">27-30</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>
    <br>
@endsection
