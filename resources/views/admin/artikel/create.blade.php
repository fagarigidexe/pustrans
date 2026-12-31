@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-plus-circle"></i> TAMBAH ARTIKEL BARU</h3>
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

                        <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="judul">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="judul" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="isi">Isi <span class="text-danger">*</span></label>
                                <textarea name="isi" id="isi" class="form-control" rows="7" required></textarea>
                            </div>



                            <div class="form-group">
                                <label for="gambar">Gambar</label>
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                                <small class="form-text text-muted">Format: JPG, PNG, GIF (Max: 5MB)</small>
                            </div>

                            <div class="form-group">
                                <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control"
                                    value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> SIMPAN
                                </button>
                                <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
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
