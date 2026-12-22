<?php
#Controller untuk menangani semua hal yang berkaitan dengan data dashboard admin

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Psikolog;
use App\Models\Siswa;
use App\Models\ProgramStudi;
use App\Models\SoalAsesmen;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalPsikolog = Psikolog::count();
        $totalAdmin = Admin::count();
        $totalPengguna = $totalSiswa + $totalPsikolog + $totalAdmin;
        $totalProdi = ProgramStudi::count();
        $totalSoal = SoalAsesmen::whereNull('id_siswa')->count();
        $totalKonsultasi = Konsultasi::count();

        // Ambil data pertumbuhan akun ditambahkan per bulan (6 bulan terakhir) dari database
        $now = now()->copy();
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->startOfMonth()->subMonths($i);
            $months->push([
                'key' => $monthDate->format('Y-m'),
                'label' => ucfirst($monthDate->copy()->locale('id')->translatedFormat('M Y')),
            ]);
        }

        $rangeStart = $now->copy()->startOfMonth()->subMonths(5)->startOfDay();
        $appTz = config('app.timezone');

        $siswaMonthly = Siswa::whereNotNull('created_at')
            ->where('created_at', '>=', $rangeStart)
            ->get(['created_at'])
            ->groupBy(fn ($item) => $item->created_at->timezone($appTz)->format('Y-m'))
            ->map->count();

        $psikologMonthly = Psikolog::whereNotNull('created_at')
            ->where('created_at', '>=', $rangeStart)
            ->get(['created_at'])
            ->groupBy(fn ($item) => $item->created_at->timezone($appTz)->format('Y-m'))
            ->map->count();

        $chartLabels = $months->pluck('label')->values()->all();
        $chartSiswaSeries = $months->map(fn ($m) => (int) ($siswaMonthly[$m['key']] ?? 0))->values()->all();
        $chartPsikologSeries = $months->map(fn ($m) => (int) ($psikologMonthly[$m['key']] ?? 0))->values()->all();
        $totalAkunDitambahkanPeriode = array_sum($chartSiswaSeries) + array_sum($chartPsikologSeries);

        // Ambil 5 user terbaru dari gabungan siswa & psikolog
        $recentSiswa = Siswa::latest()->take(5)->get()->map(function ($s) {
            $s->role = 'siswa';
            $s->name = $s->nama;
            return $s;
        });

        return view('Admin.page.dashboard', [
            'totalPengguna' => $totalPengguna,
            'totalSiswa' => $totalSiswa,
            'totalPsikolog' => $totalPsikolog,
            'totalAdmin' => $totalAdmin,
            'totalProdi' => $totalProdi,
            'totalSoal' => $totalSoal,
            'totalKonsultasi' => $totalKonsultasi,
            'recentUsers' => $recentSiswa,
            'chartLabels' => $chartLabels,
            'chartSiswaSeries' => $chartSiswaSeries,
            'chartPsikologSeries' => $chartPsikologSeries,
            'totalAkunDitambahkanPeriode' => $totalAkunDitambahkanPeriode,
            'title' => 'Dashboard Admin — Buddy For Youth (B-Youth)',
            'pageTitle' => 'Beranda',
            'active' => 'beranda',
        ]);
    }
}
