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

        .profile-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
            padding: 20px;
        }

        .profile-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 220px;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }

        .profile-card img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .profile-card a {
            color: #003366;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }

        .profile-card a:hover {
            color: #005599;
            text-decoration: underline;
        }

        .jabatan {
            font-size: 0.9rem;
            font-style: italic;
            text-align: center;
            color: #444;
        }

        h3 {
            margin-top: 40px;
            font-size: 1.1rem;
            color: #1B2C47;
        }
    </style>

    <div class="container py-5 mt-5">
        <br>

        <div class="header mb-3">
            <a href="{{ url('/') }}">Beranda ></a>
            <span class="title">Pimpinan & Staff</span>
        </div>

        <div class="title-section mb-4">
            <h1><strong>Pimpinan & Staff</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

        <main>
            <section>
                <div class="profile-column">

                    {{-- Pimpinan --}}
                    <div class="profile-card">
                        <img src="{{ asset('img/Pakyos.png') }}">
                        <a href="#">Yosritzal, S.T., M.T., Ph.D.</a>
                        <div class="jabatan">Ketua Pusat Studi</div>
                    </div>

                    <div class="profile-card">
                        <img src="{{ asset('img/Pakbayu.png') }}">
                        <a href="#">Ir. Bayu Martanto Adji, S.T., M.T., Ph.D.</a>
                        <div class="jabatan">Sekretaris</div>
                    </div>

                    <div class="profile-card">
                        <img src="{{ asset('img/buelsa.png') }}">
                        <a href="#">Elsa Eka Putra, Ph.D.</a>
                        <div class="jabatan">Bendahara</div>
                    </div>

                    {{-- Bidang Penelitian --}}
                    <h3><strong>Bidang Penelitian, Pengembangan, dan Pengabdian Masyarakat</strong></h3>

                    <div class="profile-card">
                        <img src="{{ asset('img/Pakpurnawan.png') }}">
                        <a href="#">Ir. Purnawan, M.T., Ph.D.</a>
                        <div class="jabatan">Koordinator</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/463045a2-6e7b-453d-9210-001b7dd0b048.jpg">
                        <a href="#">Mahdhivan Syafwan, Ph.D.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/66e7bb10-18de-492a-b0c0-53c336313b0c.jpg">
                        <a href="#">Hendra Gunawan, MT.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    {{-- Media --}}
                    <h3><strong>Bidang Pelatihan, Workshop, Publikasi, dan Media</strong></h3>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/0c50a14b-3c30-405d-b4aa-f25c814e8359.jpg">
                        <a href="#">Dr. Jendrius</a>
                        <div class="jabatan">Koordinator</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/2f3488f4-83f5-4324-8279-4b9b3dc327cb.jpg">
                        <a href="#">Rizki Azis, Ph.D.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/2c1e9baf-6930-4d3d-b244-30040cff06fb.jpg">
                        <a href="#">Wempie Yuliane, MSE., MSi.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    <div class="profile-card">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ3A4YnTOHv8DX01_GPPFhQkBdN8QT7CISvhw&s">
                        <a href="#">Ir. Muhammad Aminsyah, M.T.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    {{-- Pendidikan --}}
                    <h3><strong>Bidang Pendidikan</strong></h3>

                    <div class="profile-card">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQt2_S3hOyLkqCQRitGl-kp-hUoxkkb5M9S2w&s">
                        <a href="#">Yossyafra, Ph.D.</a>
                        <div class="jabatan">Koordinator</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/cc1b01e5-ea0d-40f5-972a-75dec55c90c8.jpg">
                        <a href="#">Nila Anggraeny, MSi., Psikolog</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                    <div class="profile-card">
                        <img src="https://sippmi.unand.ac.id/foto/97c9a10a-e756-4f09-81e6-0e02eb660c70.jpg">
                        <a href="#">Titi Kurniati, MT.</a>
                        <div class="jabatan">Anggota</div>
                    </div>

                </div>
            </section>
        </main>

    </div>
@endsection
