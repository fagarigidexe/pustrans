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

        .list-group-item strong {
            color: #000;
        }
    </style>

    <br>

    <div class="container py-5">

        {{-- Header Navigasi --}}
        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">SEMINAR</span>
        </div>

        {{-- Judul --}}
        <div class="title-section mb-4">
            <h1><strong>SEMINAR</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

    </div>

    <main>
        <section class="py-5" style="font-family: 'Cinzel', serif;">
            <div class="container">

                <h4 class="mb-4"><b>Tahun 2025</b></h4>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Judul Seminar</th>
                                <th>Hari/Tanggal Pelaksanaan</th>
                                <th>Pukul</th>
                                <th>Pembicara</th>
                                <th>Moderator</th>
                                <th>Tempat Pelaksanaan</th>
                                <th>Materi Webinar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>WEBINAR TRANSPORT AND SOCIETY</td>
                                <td>Jumat, 6 Agustus 2025</td>
                                <td>09.00 - selesai WIB</td>
                                <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D</td>
                                <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D</td>
                                <td>Via Zoom Meeting dan live Youtube</td>
                                <td><a href="{{ asset('assets/file/link-materi1.pdf') }}" target="_blank">Download</a></td>
                            </tr>

                            <tr>
                                <td>2</td>
                                <td>Transportation and Society : Future Mobility</td>
                                <td>Jumat, 08 Juli 2022</td>
                                <td>08.45 – 12.00 WIB</td>
                                <td>Yos Sunitiyoso, S.T., M.Eng., Ph.D.</td>
                                <td>Yossyafra, Ph.D</td>
                                <td>Departemen Teknik Sipil dan Pusat Transportasi Universitas Andalas</td>
                                <td><a href="{{ asset('assets/file/link-materi2.pdf') }}" target="_blank">Download</a></td>
                            </tr>

                            <tr>
                                <td>3</td>
                                <td>Webinar dengan topik "Transportasi Pasca Kenaikan Harga BBM Bersubsidi"</td>
                                <td>Sabtu, 24 September 2022</td>
                                <td>08.45 – 12.00 WIB</td>
                                <td>
                                    Yosritzal, Ph.D, Bayu Martanto Adji, Ph.D,
                                    Wempie Yuliane, SE., M.SE., M.Sc,
                                    Heri Nofiardi, SE., MM.
                                </td>
                                <td>Dr. Jendrius, M.Si</td>
                                <td>Departemen Teknik Sipil dan Pusat Transportasi Universitas Andalas</td>
                                <td><a href="{{ asset('assets/file/link-materi3.pdf') }}" target="_blank">Download</a></td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>
        </section>
    </main>
@endsection
