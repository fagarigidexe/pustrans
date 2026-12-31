<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $slider  = collect();
        $berita  = collect();
        $artikel = collect();
        $agenda  = collect();
        $webinar = collect();

        $total  = 0;
        $bulan  = 0;
        $hari   = 0;
        $online = 0;

        try {
            if (Schema::hasTable('berita')) {
                $hasTipe    = Schema::hasColumn('berita', 'tipe');
                $hasTanggal = Schema::hasColumn('berita', 'tanggal');

                if ($hasTipe) {
                    $slider  = DB::table('berita')->where('tipe', 'slider')->latest()->get();
                    $berita  = DB::table('berita')->where('tipe', 'berita')->latest()->limit(3)->get();
                    $artikel = $hasTanggal
                        ? DB::table('berita')->where('tipe', 'artikel')->latest('tanggal')->limit(6)->get()
                        : DB::table('berita')->where('tipe', 'artikel')->latest()->limit(6)->get();
                    $agenda  = $hasTanggal
                        ? DB::table('berita')->where('tipe', 'agenda')->orderBy('tanggal', 'asc')->get()
                        : DB::table('berita')->where('tipe', 'agenda')->latest()->get();
                    $webinar = $hasTanggal
                        ? DB::table('berita')->where('tipe', 'webinar')->orderBy('tanggal', 'asc')->get()
                        : DB::table('berita')->where('tipe', 'webinar')->latest()->get();
                } else {
                    $berita = DB::table('berita')->latest()->limit(3)->get();
                }
            }

            if (Schema::hasTable('pengunjung')) {
                DB::table('pengunjung')->insert([
                    'ip'         => $request->ip(),
                    'user_agent' => substr((string) $request->header('User-Agent'), 0, 255),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $total  = DB::table('pengunjung')->count();
                $bulan  = DB::table('pengunjung')->whereMonth('created_at', now()->month)->count();
                $hari   = DB::table('pengunjung')->whereDate('created_at', now())->count();
                $online = DB::table('pengunjung')->where('created_at', '>=', now()->subMinutes(5))->count();
            }
        } catch (Throwable $e) {
            Log::warning('HomeController fallback triggered: ' . $e->getMessage());
        }

        return view('home', compact('slider', 'berita', 'artikel', 'agenda', 'webinar', 'total', 'bulan', 'hari', 'online'));
    }
}
