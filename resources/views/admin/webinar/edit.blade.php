@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-warning">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-pencil"></i> EDIT WEBINAR</h3>
                    </div>
                    <div class="panel-body">
                        <form action="{{ route('admin.webinar.update', $webinar->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="judul">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="judul" class="form-control"
                                    value="{{ $webinar->judul }}" required>
                            </div>

                            <div class="form-group">
                                <label for="isi">Deskripsi</label>
                                <textarea name="isi" id="isi" class="form-control" rows="5">{{ $webinar->isi }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control"
                                    value="{{ date('Y-m-d', strtotime($webinar->tanggal)) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="gambar">Gambar (opsional)</label>
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                @if ($webinar->gambar)
                                    <small class="form-text text-muted">Gambar saat ini: <img
                                            src="{{ asset('upload/' . $webinar->gambar) }}" width="80"></small>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="link">Link (opsional)</label>
                                <input type="url" name="link" id="link" class="form-control"
                                    value="{{ $webinar->link }}">
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle"></i> UPDATE
                                </button>
                                <a href="{{ route('admin.webinar.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> KEMBALI
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
