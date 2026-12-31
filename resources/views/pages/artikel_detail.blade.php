@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <h1 class="mb-3">{{ $artikel->judul }}</h1>
                <p class="text-muted">
                    {{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d F Y') }}
                </p>

                @if ($artikel->gambar)
                    <img src="{{ asset('upload/' . $artikel->gambar) }}" class="img-fluid mb-4" alt="{{ $artikel->judul }}">
                @endif

                <div class="artikel-content">
                    {!! nl2br(e($artikel->isi)) !!}
                </div>

                <a href="{{ route('artikel') }}" class="btn btn-secondary mt-4">&larr; Kembali ke daftar</a>
            </div>
        </div>
    </div>
@endsection
