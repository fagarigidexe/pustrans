@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-plus-circle"></i> TAMBAH BERITA BARU</h3>
                    </div>
                    <div class="panel-body">
                        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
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
                                <label for="gambar">Gambar <span class="text-danger">*</span></label>
                                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*"
                                    required>
                                <small class="form-text text-muted">Format: JPG, PNG, GIF (Max: 5MB)</small>
                            </div>

                            <div class="form-group">
                                <label for="tipe">Tipe <span class="text-danger">*</span></label>
                                <select name="tipe" id="tipe" class="form-control" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="slider">Slider (Atas)</option>
                                    <option value="berita">Berita (Bawah)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="link">Link (Opsional)</label>
                                <input type="url" name="link" id="link" class="form-control"
                                    placeholder="https://example.com" autocomplete="off">
                                <small class="form-text text-muted">Masukkan URL lengkap yang valid, atau biarkan
                                    kosong.</small>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> SIMPAN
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
