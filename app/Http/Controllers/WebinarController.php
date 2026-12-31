<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class WebinarController extends Controller
{
    private function saveUploadSafe(Request $request): ?string
    {
        if (!$request->hasFile('gambar')) {
            return null;
        }

        $file = $request->file('gambar');
        $namaFile = time() . '_' . uniqid() . '.' . $file->extension();

        try {
            $uploadDir = public_path('upload');
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            $file->move($uploadDir, $namaFile);
            return $namaFile;
        } catch (\Throwable $e) {
            Log::warning('Webinar upload fallback to /tmp: ' . $e->getMessage());
            try {
                $file->move(sys_get_temp_dir(), $namaFile);
            } catch (\Throwable $ignored) {
            }
            return null;
        }
    }

    public function index()
    {
        $query = DB::table('berita')->where('tipe', 'webinar');
        if (Schema::hasColumn('berita', 'tanggal')) {
            $query->orderByDesc('tanggal')->orderByDesc('id');
        } else {
            $query->orderByDesc('id');
        }
        $webinar = $query->get();

        return view('admin.webinar.index', compact('webinar'));
    }

    public function create()
    {
        return view('admin.webinar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string',
            'isi'     => 'nullable|string',
            'tanggal' => 'nullable|date',
            'gambar'  => 'nullable|image|max:5120',
            'link'    => 'nullable|url',
        ]);

        $gambar = $this->saveUploadSafe($request);
        $now = now();

        $data = [
            'judul'      => $request->judul,
            'isi'        => $request->isi ?? '',
            'tipe'       => 'webinar',
            'link'       => $request->link,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        if (Schema::hasColumn('berita', 'gambar')) {
            $data['gambar'] = $gambar ?? '';
        }
        if (Schema::hasColumn('berita', 'tanggal')) {
            $data['tanggal'] = $request->tanggal ?? $now->toDateString();
        }

        DB::table('berita')->insert($data);

        return redirect()->route('admin.webinar.index')
            ->with('success', 'Webinar berhasil ditambahkan');
    }

    public function edit($id)
    {
        $webinar = DB::table('berita')->where('id', $id)->first();
        return view('admin.webinar.edit', compact('webinar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'   => 'required|string',
            'isi'     => 'nullable|string',
            'tanggal' => 'nullable|date',
            'gambar'  => 'nullable|image|max:5120',
            'link'    => 'nullable|url',
        ]);

        $now = now();
        $data = [
            'judul'      => $request->judul,
            'isi'        => $request->isi ?? '',
            'link'       => $request->link,
            'updated_at' => $now,
        ];
        if (Schema::hasColumn('berita', 'tanggal')) {
            $data['tanggal'] = $request->tanggal ?? $now->toDateString();
        }

        $gambar = $this->saveUploadSafe($request);
        if ($gambar !== null && Schema::hasColumn('berita', 'gambar')) {
            $data['gambar'] = $gambar;
        }

        DB::table('berita')->where('id', $id)->update($data);

        return redirect()->route('admin.webinar.index')
            ->with('success', 'Webinar berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('berita')->where('id', $id)->delete();
        return redirect()->route('admin.webinar.index')
            ->with('success', 'Webinar berhasil dihapus');
    }
}