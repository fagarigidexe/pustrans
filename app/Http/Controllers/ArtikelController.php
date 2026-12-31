<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    // PUBLIC INDEX - menampilkan daftar artikel (untuk front page ataupun halaman artikel saja)
    public function index()
    {
        $artikel = DB::table('berita')
            ->where('tipe', 'artikel')
            ->latest('tanggal')
            ->get();

        return view('pages.artikel', compact('artikel'));
    }

    // PUBLIC SHOW - single artikel detail
    public function show($id)
    {
        $artikel = DB::table('berita')
            ->where('tipe', 'artikel')
            ->where('id', $id)
            ->first();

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
            $request->gambar->move(public_path('upload'), $namaFile);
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
            $request->gambar->move(public_path('upload'), $namaFile);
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
