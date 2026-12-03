<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Psikolog;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    protected function currentSiswa(): ?Siswa
    {
        return Auth::guard('siswa')->user() ?? Auth::user();
    }

    /**
     * Halaman Utama Konsultasi Siswa
     */
    public function index()
    {
        $siswa = $this->currentSiswa();
        $siswaId = $siswa->id_siswa ?? $siswa->id;

        // 1. Sesi yang sudah disetujui untuk ditampilkan di Top Banner
        $activeSession = Konsultasi::where('id_siswa', $siswaId)
            ->where('status_booking', 'disetujui')
            ->where('tanggal_konsultasi', '>=', now()->toDateString())
            ->with('psikolog')
            ->orderBy('tanggal_konsultasi')
            ->orderBy('waktu_mulai')
            ->first();

        // 2. Daftar Psikolog Aktif
        $psikologs = Psikolog::where('status', 'Aktif')->get();

        // 3. Slot Konsultasi Terbuka yang Disediakan Psikolog Aktif
        $availableSlots = Konsultasi::where('status_booking', 'tersedia')
            ->where('tanggal_konsultasi', '>=', now()->toDateString())
            ->whereHas('psikolog', fn ($q) => $q->where('status', 'Aktif'))
            ->with('psikolog')
            ->orderBy('tanggal_konsultasi')
            ->orderBy('waktu_mulai')
            ->get();

        return view('Siswa.page.konsultasi', compact(
            'siswa',
            'activeSession',
            'psikologs',
            'availableSlots'
        ));
    }

    /**
     * Ajukan / Booking Jadwal Konsultasi
     */
    public function booking(Request $request)
    {
        $siswa = $this->currentSiswa();
        $siswaId = $siswa->id_siswa ?? $siswa->id;

        if (! $request->filled('id_konsultasi')) {
            $msg = 'Silakan pilih slot jadwal konsultasi yang tersedia dan sudah memiliki link Zoom.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('warning', $msg);
        }

        // Siswa memilih slot terbuka yang sudah dibuat psikolog
        $konsultasi = Konsultasi::where('id_konsultasi', $request->input('id_konsultasi'))
            ->where('status_booking', 'tersedia')
            ->first();

        if (! $konsultasi) {
            $msg = 'Slot konsultasi sudah tidak tersedia atau telah dipilih siswa lain.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        if (empty(trim((string) $konsultasi->link_zoom))) {
            $msg = 'Slot ini belum dapat dibooking karena psikolog belum menambahkan link Zoom.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }

            return back()->with('warning', $msg);
        }

        $topik = $request->input('topik_pembahasan') ?: $request->input('catatan', 'Pengajuan konsultasi minat bakat dan arah program studi.');

        $konsultasi->update([
            'id_siswa' => $siswaId,
            'tanggal_pengajuan' => now(),
            'status_booking' => 'menunggu',
            'topik_pembahasan' => $topik,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengajuan jadwal konsultasi Anda telah berhasil dikirim ke psikolog dan menunggu verifikasi.'
            ]);
        }

        return redirect()->route('siswa.riwayat_konsultasi')->with('success', 'Pengajuan jadwal konsultasi berhasil dikirim.');
    }

    /**
     * Riwayat Konsultasi Siswa
     */
    public function riwayat()
    {
        $siswa = $this->currentSiswa();
        $siswaId = $siswa->id_siswa ?? $siswa->id;

        $riwayatList = Konsultasi::where('id_siswa', $siswaId)
            ->with('psikolog')
            ->orderBy('tanggal_konsultasi', 'desc')
            ->orderBy('waktu_mulai', 'desc')
            ->get();

        return view('Siswa.page.riwayat_konsultasi', compact('siswa', 'riwayatList'));
    }

    /**
     * Batalkan Pengajuan Konsultasi
     */
    public function batal($id)
    {
        $siswa = $this->currentSiswa();
        $siswaId = $siswa->id_siswa ?? $siswa->id;

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_siswa', $siswaId)
            ->where('status_booking', 'menunggu')
            ->firstOrFail();

        // Kembalikan status jika slot terbuka atau hapus pengajuan
        $konsultasi->update([
            'id_siswa' => null,
            'tanggal_pengajuan' => null,
            'status_booking' => 'tersedia',
            'topik_pembahasan' => null,
            'catatan_evaluasi' => null,
        ]);

        return back()->with('success', 'Pengajuan konsultasi berhasil dibatalkan.');
    }
}
