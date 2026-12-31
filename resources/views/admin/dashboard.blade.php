@extends('layouts.app')

@section('content')
    <div class="dashboard-container"
        style="min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 0;">
        <div class="container">
            <!-- Header Section -->
            <div class="row" style="margin-bottom: 40px;">
                <div class="col-md-12">
                    <div class="page-header"
                        style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <div class="row">
                            <div class="col-md-8">
                                <h1 style="margin: 0; color: #667eea; font-weight: 700;">
                                    <i class="bi bi-speedometer2"></i> DASHBOARD ADMIN
                                </h1>
                                <p style="margin: 10px 0 0 0; color: #999; font-size: 16px;">
                                    Selamat datang, <strong style="color: #333;">{{ session('username') }}</strong>
                                </p>
                                <small style="color: #999;">
                                    Hari ini: <strong id="current-datetime">{{ date('d M Y, H:i') }}</strong>
                                </small>

                                <script>
                                    function updateDateTime() {
                                        const now = new Date();
                                        const options = {
                                            year: 'numeric',
                                            month: 'short',
                                            day: '2-digit',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            hour12: false
                                        };
                                        const formatter = new Intl.DateTimeFormat('id-ID', options);
                                        document.getElementById('current-datetime').textContent = formatter.format(now);
                                    }

                                    updateDateTime();
                                    setInterval(updateDateTime, 1000);
                                </script>
                            </div>
                            <div class="col-md-4 text-right">
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" style="margin-top: 10px;">
                                        <i class="bi bi-box-arrow-right"></i> LOGOUT
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row">
                <!-- Menu Cards -->
                <div class="col-md-12">
                    <div class="row">
                        <!-- Kelola Berita -->
                        <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                            <div class="dashboard-card"
                                style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s ease;">
                                <div
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; color: white;">
                                    <i class="bi bi-newspaper"
                                        style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    <h3 style="margin: 0; font-weight: 700;">KELOLA BERITA</h3>
                                    <p style="margin: 5px 0 0 0; opacity: 0.9;">Kelola slide dan berita website</p>
                                </div>
                                <div style="padding: 20px;">
                                    <p style="color: #666; margin: 0 0 15px 0;">
                                        Tambah, edit, dan hapus berita untuk halaman utama website. Anda dapat mengelola
                                        berita dan slider di sini.
                                    </p>
                                    <a href="{{ route('admin.berita.index') }}" class="btn btn-primary btn-block"
                                        style="display: block; padding: 12px; text-align: center; text-decoration: none; background: #667eea; color: white; border-radius: 5px; font-weight: 600; transition: all 0.3s;">
                                        <i class="bi bi-arrow-right-circle"></i> BUKA PANEL BERITA
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kelola Artikel -->
                        <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                            <div class="dashboard-card"
                                style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s ease;">
                                <div
                                    style="background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%); padding: 30px; color: white;">
                                    <i class="bi bi-file-earmark-text"
                                        style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    <h3 style="margin: 0; font-weight: 700;">KELOLA ARTIKEL</h3>
                                    <p style="margin: 5px 0 0 0; opacity: 0.9;">Kelola artikel publikasi</p>
                                </div>
                                <div style="padding: 20px;">
                                    <p style="color: #666; margin: 0 0 15px 0;">
                                        Tambah, edit, dan hapus artikel publikasi yang tampil di homepage.
                                    </p>
                                    <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary btn-block"
                                        style="display: block; padding: 12px; text-align: center; text-decoration: none; background: #ff9a9e; color: white; border-radius: 5px; font-weight: 600; transition: all 0.3s;">
                                        <i class="bi bi-arrow-right-circle"></i> BUKA PANEL ARTIKEL
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kelola Agenda -->
                        <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                            <div class="dashboard-card"
                                style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s ease;">
                                <div
                                    style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); padding: 30px; color: white;">
                                    <i class="bi bi-calendar-event"
                                        style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    <h3 style="margin: 0; font-weight: 700;">KELOLA AGENDA</h3>
                                    <p style="margin: 5px 0 0 0; opacity: 0.9;">Tambah dan kelola acara/agendamento</p>
                                </div>
                                <div style="padding: 20px;">
                                    <p style="color: #666; margin: 0 0 15px 0;">
                                        Buat, edit, atau hapus agenda yang akan ditampilkan di halaman depan.
                                    </p>
                                    <a href="{{ route('admin.agenda.index') }}" class="btn btn-info btn-block"
                                        style="display: block; padding: 12px; text-align: center; text-decoration: none; background: #30cfd0; color: white; border-radius: 5px; font-weight: 600; transition: all 0.3s;">
                                        <i class="bi bi-arrow-right-circle"></i> BUKA PANEL AGENDA
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kelola Webinar -->
                        <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                            <div class="dashboard-card"
                                style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s ease;">
                                <div
                                    style="background: linear-gradient(135deg, #ff9a9e 0%, #f093fb 100%); padding: 30px; color: white;">
                                    <i class="bi bi-camera-video"
                                        style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    <h3 style="margin: 0; font-weight: 700;">KELOLA WEBINAR</h3>
                                    <p style="margin: 5px 0 0 0; opacity: 0.9;">Tambahkan dan kelola informasi webinar</p>
                                </div>
                                <div style="padding: 20px;">
                                    <p style="color: #666; margin: 0 0 15px 0;">
                                        Tambah, edit, dan hapus detail webinar untuk ditampilkan pada situs.
                                    </p>
                                    <a href="{{ route('admin.webinar.index') }}" class="btn btn-warning btn-block"
                                        style="display: block; padding: 12px; text-align: center; text-decoration: none; background: #f093fb; color: white; border-radius: 5px; font-weight: 600; transition: all 0.3s;">
                                        <i class="bi bi-arrow-right-circle"></i> BUKA PANEL WEBINAR
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Statistik Card -->
                        <div class="col-md-6 col-sm-12" style="margin-bottom: 20px;">
                            <div class="dashboard-card"
                                style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden;">
                                <div
                                    style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 30px; color: white;">
                                    <i class="bi bi-graph-up"
                                        style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                                    <h3 style="margin: 0; font-weight: 700;">STATISTIK</h3>
                                    <p style="margin: 5px 0 0 0; opacity: 0.9;">Informasi ringkas</p>
                                </div>
                                <div style="padding: 20px;">
                                    @php
                                        $totalBerita = \Illuminate\Support\Facades\DB::table('berita')
                                            ->where('tipe', 'berita')
                                            ->count();
                                        $totalArtikel = \Illuminate\Support\Facades\DB::table('berita')
                                            ->where('tipe', 'artikel')
                                            ->count();
                                        $totalAgenda = \Illuminate\Support\Facades\DB::table('berita')
                                            ->where('tipe', 'agenda')
                                            ->count();
                                        $totalWebinar = \Illuminate\Support\Facades\DB::table('berita')
                                            ->where('tipe', 'webinar')
                                            ->count();
                                        $totalVisitors = 0;
                                        if (\Illuminate\Support\Facades\Schema::hasTable('pengunjung')) {
                                            $totalVisitors = \Illuminate\Support\Facades\DB::table(
                                                'pengunjung',
                                            )->count();
                                        }
                                    @endphp
                                    <div style="margin-bottom: 15px;">
                                        <p style="color: #999; margin: 0 0 5px 0; font-size: 14px;">Total Berita</p>
                                        <h2 style="margin: 0; color: #f5576c; font-weight: 700;">{{ $totalBerita }}</h2>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <p style="color: #999; margin: 0 0 5px 0; font-size: 14px;">Total Artikel</p>
                                        <h2 style="margin: 0; color: #ff9a9e; font-weight: 700;">{{ $totalArtikel }}</h2>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <p style="color: #999; margin: 0 0 5px 0; font-size: 14px;">Total Agenda</p>
                                        <h2 style="margin: 0; color: #667eea; font-weight: 700;">{{ $totalAgenda }}</h2>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <p style="color: #999; margin: 0 0 5px 0; font-size: 14px;">Total Webinar</p>
                                        <h2 style="margin: 0; color: #f093fb; font-weight: 700;">{{ $totalWebinar }}</h2>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <p style="color: #999; margin: 0 0 5px 0; font-size: 14px;">Total Pengunjung</p>
                                        <h2 style="margin: 0; color: #ff6600; font-weight: 700;">{{ $totalVisitors }}</h2>
                                    </div>
                                    <hr style="margin: 15px 0; border: none; border-top: 1px solid #eee;">
                                    <a href="{{ route('admin.berita.create') }}" class="btn btn-success btn-block"
                                        style="display: block; padding: 12px; text-align: center; text-decoration: none; background: #4CAF50; color: white; border-radius: 5px; font-weight: 600; transition: all 0.3s;">
                                        <i class="bi bi-plus-circle"></i> TAMBAH BERITA BARU
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="row" style="margin-top: 40px;">
                <div class="col-md-12">
                    <div
                        style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0 0 15px 0; color: #333;">
                            <i class="bi bi-lightning"></i> AKSES CEPAT
                        </h4>
                        <div class="row">
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.berita.index') }}" class="btn btn-info btn-sm btn-block">
                                    <i class="bi bi-list"></i> Daftar Berita
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.berita.create') }}" class="btn btn-success btn-sm btn-block">
                                    <i class="bi bi-plus"></i> Tambah Berita
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.artikel.index') }}" class="btn btn-info btn-sm btn-block">
                                    <i class="bi bi-list"></i> Daftar Artikel
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.artikel.create') }}" class="btn btn-success btn-sm btn-block">
                                    <i class="bi bi-plus"></i> Tambah Artikel
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.agenda.index') }}" class="btn btn-info btn-sm btn-block">
                                    <i class="bi bi-list"></i> Daftar Agenda
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.agenda.create') }}" class="btn btn-success btn-sm btn-block">
                                    <i class="bi bi-plus"></i> Tambah Agenda
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.webinar.index') }}" class="btn btn-info btn-sm btn-block">
                                    <i class="bi bi-list"></i> Daftar Webinar
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('admin.webinar.create') }}" class="btn btn-success btn-sm btn-block">
                                    <i class="bi bi-plus"></i> Tambah Webinar
                                </a>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-2" style="margin-bottom: 10px;">
                                <a href="{{ route('home') }}" class="btn btn-default btn-sm btn-block">
                                    <i class="bi bi-house"></i> Halaman Utama
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .dashboard-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .btn-block {
            width: 100%;
            display: block !important;
        }

        .btn-block:hover {
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .page-header {
                text-align: center !important;
            }

            .page-header .text-right {
                text-align: center !important;
                margin-top: 15px;
            }
        }
    </style>
@endsection
