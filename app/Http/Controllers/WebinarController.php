<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebinarController extends Controller
{
    public function index()
    {
        $webinar = DB::table('berita')
            ->where('tipe', 'webinar')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.webinar.index', compact('webinar'));
    }

    public function create()
    {
        return view('admin.webinar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'isi' => 'nullable|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|max:5120',
            'link' => 'nullable|url'
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $namaFile = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('upload'), $namaFile);
            $gambar = $namaFile;
        }

        DB::table('berita')->insert([
            'judul' => $request->judul,
            'isi' => $request->isi ?? '',
            'gambar' => $gambar ?? '',
            'tanggal' => $request->tanggal,
            'tipe' => 'webinar',
            'link' => $request->link,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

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
            'judul' => 'required|string',
            'isi' => 'nullable|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|max:5120',
            'link' => 'nullable|url'
        ]);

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
