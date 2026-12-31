@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-warning">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-pencil"></i> EDIT BERITA</h3>
                    </div>
                    <div class="panel-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                        aria-hidden="true">&times;</span></button>
                                <ul style="margin: 0;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="judul">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="judul" class="form-control"
                                    value="{{ $berita->judul }}" required>
                            </div>

                            <div class="form-group">
                                <label for="isi">Isi <span class="text-danger">*</span></label>
                                <textarea name="isi" id="isi" class="form-control" rows="7" required>{{ $berita->isi }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="gambar">Gambar</label>
                                @if ($berita->gambar)
                                    <div style="margin-bottom:10px;">
                                        <img src="{{ asset('upload/' . $berita->gambar) }}" width="120"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                <small class="form-text text-muted">Biarkan kosong untuk mempertahankan gambar lama.</small>
                            </div>

                            <div class="form-group">
                                <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control"
                                    value="{{ date('Y-m-d', strtotime($berita->tanggal)) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="link">Link (Opsional)</label>
                                <input type="url" name="link" id="link" class="form-control"
                                    placeholder="https://example.com" value="{{ $berita->link ?? '' }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle"></i> UPDATE
                                </button>
                                <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">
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
