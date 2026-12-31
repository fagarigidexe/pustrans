<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgendaController extends Controller
{
    /**
     * Daftar agenda untuk dashboard admin
     */
    public function index()
    {
        $agenda = DB::table('berita')
            ->where('tipe', 'agenda')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.agenda.index', compact('agenda'));
    }

    /**
     * formulir tambah agenda baru
     */
    public function create()
    {
        return view('admin.agenda.create');
    }

    /**
     * simpan agenda
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'link' => 'nullable|url',
        ]);

        // minimal fields since form sends only judul
        DB::table('berita')->insert([
            'judul' => $request->judul,
            'isi' => '',
            'gambar' => '',
            'link' => $request->link,
            'tipe' => 'agenda',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan');
    }

    public function edit($id)
    {
        $agenda = DB::table('berita')->where('id', $id)->first();
        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'link' => 'nullable|url',
        ]);

        DB::table('berita')->where('id', $id)->update([
            'judul' => $request->judul,
            'isi' => '',
            'gambar' => '',
            'link' => $request->link,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('berita')->where('id', $id)->delete();
        return redirect()->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus');
    }
}
