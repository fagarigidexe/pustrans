<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($berita as $no => $b)
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->tanggal }}</td>

                <td>
                    <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="{{ route('admin.berita.hapus', $b->id) }}"
                        onclick="return confirm('Yakin hapus berita ini?')" class="btn btn-danger btn-sm">
                        Hapus
                    </a>
                </td>

            </tr>
        @endforeach
    </tbody>
</table>
