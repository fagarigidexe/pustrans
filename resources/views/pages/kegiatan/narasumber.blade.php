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
    </style>

    <br>

    <div class="container py-5">

        {{-- Header Navigasi --}}
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">NARASUMBER</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-4">
            <h1><strong>NARASUMBER</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <main>
            <div class="container my-4">

                <h4 class="mb-3">Tahun 2025</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>Kegiatan</th>
                                <th>Level</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Personil Pustral</th>
                                <th>Peran</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td class="text-center">1</td>
                                <td>
                                    <a href="#">
                                        WEBINAR TRANSPORT AND SOCIETY
                                    </a>
                                </td>
                                <td class="text-center">Nasional</td>
                                <td class="text-center">28 Juni 2024</td>
                                <td class="text-center">Padang</td>
                                <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                                <td class="text-center">Narasumber</td>
                            </tr>

                            <tr>
                                <td class="text-center">2</td>
                                <td>
                                    <a href="#">
                                        Transportasi Pasca Kenaikan Harga BBM Bersubsidi
                                    </a>
                                </td>
                                <td class="text-center">Nasional</td>
                                <td class="text-center">10 April 2024</td>
                                <td class="text-center">Padang</td>
                                <td>
                                    - Yosritzal, Ph.D (Kepala Pusat Transportasi Universitas Andalas)<br>
                                    - Bayu Martanto Adji, Ph.D (Dosen Departemen Sipil Universitas Andalas)<br>
                                    - Wempie Yuliane, SE., M.SE., M.Sc (Dosen Fakultas Ekonomi Universitas Andalas)<br>
                                    - Heri Nofiardi, SE., MM. (Kadishub Provinsi Sumatera Barat)
                                </td>
                                <td class="text-center">Narasumber</td>
                            </tr>

                            <tr>
                                <td class="text-center">3</td>
                                <td>
                                    <a href="#">
                                        Transportation and Society : Future Mobility
                                    </a>
                                </td>
                                <td class="text-center">Nasional</td>
                                <td class="text-center">15 Februari 2025</td>
                                <td class="text-center">Padang</td>
                                <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                                <td class="text-center">Narasumber</td>
                            </tr>

                        </tbody>

                    </table>
                </div>

            </div>
        </main>

    </div>
@endsection
