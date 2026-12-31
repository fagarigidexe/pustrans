@extends('layouts.app')

@section('content')
    <div class="container" style="margin: 30px 0;">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="bi bi-file-earmark-text"></i> DATA ARTIKEL</h3>
                    </div>
                    <div class="panel-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                        aria-hidden="true">&times;</span></button>
                                <strong>Sukses!</strong> {{ session('success') }}
                            </div>
                        @endif

                        <a href="{{ route('admin.artikel.create') }}" class="btn btn-success btn-sm"
                            style="margin-bottom: 15px;">
                            <i class="bi bi-plus-circle"></i> TAMBAH ARTIKEL
                        </a>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead style="background-color: #f5f5f5;">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 25%;">Judul</th>
                                        <th style="width: 15%;">Tanggal</th>
                                        <th style="width: 15%;">Gambar</th>
                                        <th style="width: 25%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($artikel as $no => $a)
                                        <tr>
                                            <td>{{ $no + 1 }}</td>
                                            <td>{{ $a->judul }}</td>
                                            <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}</td>
                                            <td>
                                                @if ($a->gambar)
                                                    <img src="{{ asset('upload/' . $a->gambar) }}" width="80"
                                                        class="img-thumbnail">
                                                @else
                                                    <span class="text-muted">Tidak ada gambar</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.artikel.edit', $a->id) }}"
                                                    class="btn btn-warning btn-xs" title="Edit">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <a href="{{ route('admin.artikel.hapus', $a->id) }}"
                                                    class="btn btn-danger btn-xs"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')"
                                                    title="Hapus">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                <em>Tidak ada data artikel</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .btn-xs {
            padding: 3px 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        .table-responsive {
            overflow-x: auto;
        }
    </style>
@endsection
