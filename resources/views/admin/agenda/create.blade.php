@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-plus-circle"></i> TAMBAH AGENDA BARU</h3>
                    </div>
                    <div class="panel-body">
                        <form action="{{ route('admin.agenda.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="judul">Judul <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="judul" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="link">Link (Opsional)</label>
                                <input type="url" name="link" id="link" class="form-control"
                                    placeholder="https://example.com">
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-info">
                                    <i class="bi bi-check-circle"></i> SIMPAN
                                </button>
                                <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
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
