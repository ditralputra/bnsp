<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use App\Models\Penumpang;
use App\Models\Kereta;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $bulanIni  = Carbon::now()->month;
        $tahunIni  = Carbon::now()->year;

        $stats = [
            'penumpang'       => Penumpang::count(),
            'jadwal_aktif'    => Jadwal::whereDate('tanggal', '>=', $today)->count(),
            'total_pemesanan' => Pemesanan::count(),
            'kereta'          => Kereta::count(),
        ];

        $harian = [
            'pemesanan'  => Pemesanan::whereDate('tanggal_pesan', $today)->count(),
            'penumpang'  => Penumpang::whereDate('created_at', $today)->count(),
        ];

        $bulanan = [
            'pemesanan'  => Pemesanan::whereMonth('tanggal_pesan', $bulanIni)
                                ->whereYear('tanggal_pesan', $tahunIni)->count(),
            'pendapatan' => Pemesanan::join('jadwals', 'pemesanans.jadwal_id', '=', 'jadwals.id')
                                ->whereMonth('pemesanans.tanggal_pesan', $bulanIni)
                                ->whereYear('pemesanans.tanggal_pesan', $tahunIni)
                                ->sum('jadwals.harga'),
        ];

        $tahunan = [
            'pemesanan'  => Pemesanan::whereYear('tanggal_pesan', $tahunIni)->count(),
            'pendapatan' => Pemesanan::join('jadwals', 'pemesanans.jadwal_id', '=', 'jadwals.id')
                                ->whereYear('pemesanans.tanggal_pesan', $tahunIni)
                                ->sum('jadwals.harga'),
            'penumpang'  => Penumpang::whereYear('created_at', $tahunIni)->count(),
        ];

        // Grafik harian: 7 hari terakhir
        $chartHarian = collect(range(6, 0))->map(fn($i) => [
            'label' => Carbon::today()->subDays($i)->translatedFormat('d M'),
            'count' => Pemesanan::whereDate('tanggal_pesan', Carbon::today()->subDays($i))->count(),
        ])->values();

        // Grafik bulanan: 6 bulan terakhir
        $chartBulanan = collect(range(5, 0))->map(fn($i) => [
            'label' => Carbon::now()->subMonths($i)->translatedFormat('M Y'),
            'count' => Pemesanan::whereMonth('tanggal_pesan', Carbon::now()->subMonths($i)->month)
                            ->whereYear('tanggal_pesan', Carbon::now()->subMonths($i)->year)
                            ->count(),
        ])->values();

        // Grafik tahunan: 12 bulan tahun ini
        $chartTahunan = collect(range(1, 12))->map(fn($m) => [
            'label' => Carbon::createFromDate($tahunIni, $m, 1)->translatedFormat('M'),
            'count' => Pemesanan::whereYear('tanggal_pesan', $tahunIni)
                            ->whereMonth('tanggal_pesan', $m)->count(),
        ])->values();

        // 5 pemesanan terbaru
        $pemesananTerbaru = Pemesanan::with(['penumpang', 'jadwal.asal', 'jadwal.tujuan', 'jadwal.kereta'])
                                ->latest()
                                ->limit(5)
                                ->get();

        return view('admin.dashboard', compact(
            'stats', 'harian', 'bulanan', 'tahunan',
            'chartHarian', 'chartBulanan', 'chartTahunan',
            'pemesananTerbaru'
        ));
    }
}
