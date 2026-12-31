<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // ambil data jika tabel 'berita' ada, jika tidak gunakan koleksi kosong
        if (Schema::hasTable('berita')) {
            $slider = DB::table('berita')
                ->where('tipe', 'slider')
                ->latest()
                ->get();

            $berita = DB::table('berita')
                ->where('tipe', 'berita')
                ->latest()
                ->limit(3)
                ->get();

            $artikel = DB::table('berita')
                ->where('tipe', 'artikel')
                ->latest('tanggal')
                ->limit(6)
                ->get();

            $agenda = DB::table('berita')
                ->where('tipe', 'agenda')
                ->orderBy('tanggal', 'asc')
                ->get();

            $webinar = DB::table('berita')
                ->where('tipe', 'webinar')
                ->orderBy('tanggal', 'asc')
                ->get();
        } else {
            $slider = collect();
            $berita = collect();
            $artikel = collect();
            $agenda = collect();
            $webinar = collect();
        }

        // statistik pengunjung
        $total  = 0;
        $bulan  = 0;
        $hari   = 0;
        $online = 0;

        if (Schema::hasTable('pengunjung')) {
            // catat kunjungan sederhana (satu record per request)
            DB::table('pengunjung')->insert([
                'ip' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $total = DB::table('pengunjung')->count();
            $bulan = DB::table('pengunjung')
                ->whereMonth('created_at', now()->month)
                ->count();
            $hari = DB::table('pengunjung')
                ->whereDate('created_at', now())
                ->count();
            // online = kunjungan 5 menit terakhir
            $online = DB::table('pengunjung')
                ->where('created_at', '>=', now()->subMinutes(5))
                ->count();
        }

        return view('home', compact('slider', 'berita', 'artikel', 'agenda', 'webinar', 'total', 'bulan', 'hari', 'online'));
    }
}
