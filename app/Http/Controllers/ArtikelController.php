<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ArtikelController extends Controller
{
    // PUBLIC INDEX - menampilkan daftar artikel (untuk front page ataupun halaman artikel saja)
    public function index()
    {
        $artikel = collect();

        try {
            if (Schema::hasTable('berita')) {
                $query = DB::table('berita');

                if (Schema::hasColumn('berita', 'tipe')) {
                    $query->where('tipe', 'artikel');
                }

                $artikel = Schema::hasColumn('berita', 'tanggal')
                    ? $query->latest('tanggal')->get()
                    : $query->latest()->get();
            }
        } catch (Throwable $e) {
            Log::warning('ArtikelController@index fallback triggered: ' . $e->getMessage());
        }

        return view('pages.artikel', compact('artikel'));
    }

    // PUBLIC SHOW - single artikel detail
    public function show($id)
    {
        $artikel = null;

        try {
            if (Schema::hasTable('berita')) {
                $query = DB::table('berita')->where('id', $id);

                if (Schema::hasColumn('berita', 'tipe')) {
                    $query->where('tipe', 'artikel');
                }

                $artikel = $query->first();
            }
        } catch (Throwable $e) {
            Log::warning('ArtikelController@show fallback triggered: ' . $e->getMessage());
        }

        if (! $artikel) {
            abort(404);
        }

        return view('pages.artikel_detail', compact('artikel'));
    }

    /*
    ==========================
    ADMIN CRUD for Artikel
    ==========================
    */
    public function adminIndex()
    {
        $artikel = DB::table('berita')
            ->where('tipe', 'artikel')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.artikel.index', compact('artikel'));
    }

    public function adminCreate()
    {
        return view('admin.artikel.create');
    }

    public function adminStore(Request $request)
    {
        // validate input
        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|max:5120',
            'tanggal' => 'required|date',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $namaFile = time() . '.' . $request->gambar->extension();
            try { $d = public_path("upload"); if (!is_dir($d)) { @mkdir($d, 0775, true); } $request->gambar->move($d, $namaFile); } catch (\Throwable $e) { \Illuminate\Support\Facades\Log::warning("Artikel upload fallback: " . $e->getMessage()); $gambar = null; }
            $gambar = $namaFile;
        }

        DB::table('berita')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $gambar,
            'tanggal' => $request->tanggal,
            'tipe' => 'artikel',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan');
    }

    public function adminEdit($id)
    {
        $artikel = DB::table('berita')->where('id', $id)->first();
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string',
            'isi' => 'required|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|max:5120',
        ]);

        $artikel = DB::table('berita')->where('id', $id)->first();
        if (!$artikel) {
            return redirect()->route('admin.artikel.index')
                ->with('error', 'Artikel tidak ditemukan');
        }

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'updated_at' => now(),
        ];

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($artikel->gambar && file_exists(public_path('upload/' . $artikel->gambar))) {
                unlink(public_path('upload/' . $artikel->gambar));
            }

            $namaFile = time() . '.' . $request->gambar->extension();
            try { $d = public_path("upload"); if (!is_dir($d)) { @mkdir($d, 0775, true); } $request->gambar->move($d, $namaFile); } catch (\Throwable $e) { \Illuminate\Support\Facades\Log::warning("Artikel upload fallback: " . $e->getMessage()); $gambar = null; }
            $data['gambar'] = $namaFile;
        }

        DB::table('berita')->where('id', $id)->update($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diupdate');
    }

    public function adminDestroy($id)
    {
        DB::table('berita')->where('id', $id)->delete();
        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus');
    }
}