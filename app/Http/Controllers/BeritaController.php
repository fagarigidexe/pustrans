<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BeritaController extends Controller
{
    /*
    ==========================
    LIST BERITA (DASHBOARD)
    ==========================
    */
    public function index()
    {
        $berita = DB::table('berita')
            ->whereIn('tipe', ['slider', 'berita'])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.berita.index', compact('berita'));
    }

    /*
    ==========================
    FORM TAMBAH BERITA
    ==========================
    */
    public function create()
    {
        return view('admin.berita.create');
    }

    /*
    ==========================
    SIMPAN BERITA
    ==========================
    */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            'tipe' => 'required|in:slider,berita',
            'link' => 'nullable|url',
        ]);

        $gambar = null;

        try {
            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $namaFile = time() . '.' . $file->getClientOriginalExtension();

                // Pastikan folder upload ada dan writable
                $uploadPath = public_path('upload');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $file->move($uploadPath, $namaFile);
                $gambar = $namaFile;
            }

            DB::table('berita')->insert([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'gambar' => $gambar,
                'link' => $request->link,
                'tanggal' => now(),
                'tipe' => $request->tipe,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil ditambahkan');
        } catch (\Exception $e) {
            // Hapus file jika upload berhasil tapi insert gagal
            if ($gambar && file_exists(public_path('upload/' . $gambar))) {
                unlink(public_path('upload/' . $gambar));
            }

            return back()->withInput()
                ->with('error', 'Gagal menambahkan berita: ' . $e->getMessage());
        }
    }


    // ================= EDIT =================
    public function edit($id)
    {
        $berita = DB::table('berita')->where('id', $id)->first();

        if (!$berita) {
            return redirect()->route('admin.berita.index')
                ->with('error', 'Berita tidak ditemukan');
        }

        return view('admin.berita_edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'link' => 'nullable|url',
            'tanggal' => 'nullable|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ]);

        try {
            $data = [
                'judul' => $request->judul,
                'isi' => $request->isi,
                'tanggal' => $request->tanggal,
                'link' => $request->link,
                'updated_at' => now(),
            ];

            if ($request->hasFile('gambar')) {
                $namaFile = time() . '.' . $request->gambar->extension();
                $request->gambar->move(public_path('upload'), $namaFile);
                $data['gambar'] = $namaFile;
            }

            DB::table('berita')->where('id', $id)->update($data);

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil diupdate');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal mengupdate berita: ' . $e->getMessage());
        }
    }

    // ================= HAPUS =================
    public function destroy($id)
    {
        try {
            $berita = DB::table('berita')->where('id', $id)->first();

            if (!$berita) {
                return redirect()->route('admin.berita.index')
                    ->with('error', 'Berita tidak ditemukan');
            }

            // Hapus gambar jika ada
            if ($berita->gambar && file_exists(public_path('upload/' . $berita->gambar))) {
                unlink(public_path('upload/' . $berita->gambar));
            }

            DB::table('berita')->where('id', $id)->delete();

            return redirect()->route('admin.berita.index')
                ->with('success', 'Berita berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('admin.berita.index')
                ->with('error', 'Gagal menghapus berita: ' . $e->getMessage());
        }
    }
}
