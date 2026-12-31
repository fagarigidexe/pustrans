@extends('layouts.app')

@section('title', 'ARSIP – Pusat Studi Transportasi Andalas')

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
            <span class="title">ARSIP</span>
        </div>

        <!-- Judul dan Tanggal -->
        <div class="title-section mb-4">
            <h1><strong>ARSIP</strong></h1>
            <div class="date">02 Agustus 2025, 09:53 | Admin</div>
        </div>

    </div>

    <main class="py-5" style="background-color:#fff; font-family: 'Cinzel', serif;">
        <div class="container">

            <!-- Search Bar -->
            <div>
                <h3 class="mb-3">Masukkan kata kunci</h3>
                <form action="{{ route('arsip') }}" method="GET" class="d-flex justify-content-center">
                    <div class="input-group" style="max-width: 400px;">
                        <input type="text" class="form-control" name="search"
                            placeholder="Cari informasi pelatihan, workshop, seminar" value="{{ request('search') }}">
                        <button class="btn btn-warning" type="submit">Cari</button>
                    </div>
                </form>
            </div>

            <!-- 3 Kolom -->
            <div class="row text-center g-5 mt-4">

                @php
                    $search = strtolower(request('search', ''));

                    $webinar = \Illuminate\Support\Facades\DB::table('berita')
                        ->where('tipe', 'webinar')
                        ->orderBy('id', 'desc')
                        ->get();

                    $agenda = \Illuminate\Support\Facades\DB::table('berita')
                        ->where('tipe', 'agenda')
                        ->orderBy('id', 'desc')
                        ->get();

                    if ($search) {
                        $webinar = $webinar->filter(function ($item) use ($search) {
                            return str_contains(strtolower($item->judul), $search);
                        });
                        $agenda = $agenda->filter(function ($item) use ($search) {
                            return str_contains(strtolower($item->judul), $search);
                        });
                    }
                @endphp

                <!-- Webinar -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <i class="bi bi-folder-fill" style="font-size:70px;"></i>
                    </div>
                    <h5 class="mb-3">Webinar</h5>
                    @if ($webinar->count() > 0)
                        <ul class="list-unstyled text-start">
                            @foreach ($webinar->take(5) as $item)
                                <li class="mb-2">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <a href="{{ $item->link ?? '#' }}" target="{{ $item->link ? '_blank' : '' }}"
                                        style="color: #333; text-decoration: none;">
                                        {{ $item->judul }}
                                    </a>
                                </li>
                            @endforeach
                            @if ($webinar->count() > 5)
                                <li class="text-muted">Show Remaining Articles ({{ $webinar->count() - 5 }})</li>
                            @endif
                        </ul>
                    @else
                        <p class="text-muted">Tidak ada hasil ditemukan</p>
                    @endif
                </div>

                <!-- Agenda -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <i class="bi bi-folder-fill" style="font-size:70px;"></i>
                    </div>
                    <h5 class="mb-3">Agenda</h5>
                    @if ($agenda->count() > 0)
                        <ul class="list-unstyled text-start">
                            @foreach ($agenda->take(5) as $item)
                                <li class="mb-2">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <a href="{{ $item->link ?? '#' }}" target="{{ $item->link ? '_blank' : '' }}"
                                        style="color: #333; text-decoration: none;">
                                        {{ $item->judul }}
                                    </a>
                                </li>
                            @endforeach
                            @if ($agenda->count() > 5)
                                <li class="text-muted">Show Remaining Articles ({{ $agenda->count() - 5 }})</li>
                            @endif
                        </ul>
                    @else
                        <p class="text-muted">Tidak ada hasil ditemukan</p>
                    @endif
                </div>

            </div>

        </div>
    </main>

@endsection
