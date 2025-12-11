<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\Keluarga;
use Illuminate\Support\Facades\Cache;


class PublicController extends Controller
{
    // ----------------------------
    // Halaman Beranda
    // ----------------------------
    public function index()
    {
        return view('public.index', [
            'totalPenduduk' => Penduduk::count(),
            'totalKK'       => Keluarga::count(),
            'totalLayanan'  => 7, // nanti diganti dinamis setelah fitur surat jadi
            'desaStatus'    => 'Desa Cinta Statistik '
        ]);
    }

    // ----------------------------
    // Profil Desa
    // ----------------------------
    public function profile()
    {
        return view('public.profile');
    }

    // ----------------------------
    // Statistik Desa
    // ----------------------------
    public function statistik()
    {
        return view('public.statistik');
    }

    // ----------------------------
    // Kontak Desa
    // ----------------------------
    public function contact()
    {
        return view('public.contact');
    }

    // ----------------------------
    // API Statistik -> untuk Chart.js
    // ----------------------------
    public function apiStatistik(Request $request)
    {
        // Optional: cache hasil selama 5 menit agar tidak query berulang
        $data = Cache::remember('statistik_desacantik', 300, function () {
            // 1) Gender (L/P atau label lain)
            $gender = Penduduk::selectRaw('jenis_kelamin, COUNT(*) as total')
                ->groupBy('jenis_kelamin')
                ->get()
                ->pluck('total', 'jenis_kelamin')
                ->toArray();

            // 2) Pekerjaan Top 10
            $occupation = Penduduk::selectRaw('pekerjaan, COUNT(*) as total')
                ->whereNotNull('pekerjaan')
                ->where('pekerjaan', '<>', '')
                ->groupBy('pekerjaan')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->pluck('total', 'pekerjaan')
                ->toArray();

            // 3) Kelompok usia
            // Pastikan kolom `usia` sudah ada dan berisi integer
            $ageGroups = [
                '0-5'   => Penduduk::whereBetween('usia', [0, 5])->count(),
                '6-12'  => Penduduk::whereBetween('usia', [6, 12])->count(),
                '13-17' => Penduduk::whereBetween('usia', [13, 17])->count(),
                '18-30' => Penduduk::whereBetween('usia', [18, 30])->count(),
                '31-45' => Penduduk::whereBetween('usia', [31, 45])->count(),
                '46+'   => Penduduk::where('usia', '>=', 46)->count(),
            ];

            // 4) Agama
            $agama = Penduduk::selectRaw('agama, COUNT(*) as total')
                ->whereNotNull('agama')
                ->where('agama', '<>', '')
                ->groupBy('agama')
                ->get()
                ->pluck('total', 'agama')
                ->toArray();

            // 5) Pendidikan
            $pendidikan = Penduduk::selectRaw('pendidikan, COUNT(*) as total')
                ->whereNotNull('pendidikan')
                ->where('pendidikan', '<>', '')
                ->groupBy('pendidikan')
                ->get()
                ->pluck('total', 'pendidikan')
                ->toArray();

            // 6) Golongan darah
            $golonganDarah = Penduduk::selectRaw('golongan_darah, COUNT(*) as total')
                ->whereNotNull('golongan_darah')
                ->where('golongan_darah', '<>', '')
                ->groupBy('golongan_darah')
                ->get()
                ->pluck('total', 'golongan_darah')
                ->toArray();

            // 7) Status Perkawinan
            $statusNikah = Penduduk::selectRaw('status, COUNT(*) as total')
                ->whereNotNull('status')
                ->where('status', '<>', '')
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status')
                ->toArray();

            // 8) Penduduk per Dusun (gabung ke tabel keluarga)
            // NOTE: sesuaikan nama tabel keluarga jika berbeda
            $pendudukByDusun = Penduduk::join('keluargas', 'penduduks.keluarga_id', '=', 'keluargas.id')
                ->selectRaw('keluargas.dusun as dusun, COUNT(*) as total')
                ->groupBy('keluargas.dusun')
                ->get()
                ->pluck('total', 'dusun')
                ->toArray();

            // 9) Ringkasan: total penduduk, total KK
            $summary = [
                'totalPenduduk' => Penduduk::count(),
                'totalKK'       => Keluarga::count(),
            ];

            return [
                'summary'        => $summary,
                'gender'         => $gender,
                'occupation'     => $occupation,
                'ageGroups'      => $ageGroups,
                'agama'          => $agama,
                'pendidikan'     => $pendidikan,
                'golonganDarah'  => $golonganDarah,
                'statusNikah'    => $statusNikah,
                'pendudukByDusun' => $pendudukByDusun,
            ];
        });

        return response()->json($data);
    }
}
