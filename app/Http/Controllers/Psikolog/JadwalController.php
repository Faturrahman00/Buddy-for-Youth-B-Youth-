<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    protected function currentPsikolog(): ?Psikolog
    {
        return Auth::guard('psikolog')->user() ?? Auth::user();
    }

    public function index()
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;

        // Ambil semua slot konsultasi milik psikolog ini
        $allSlots = Konsultasi::where('id_psikolog', $psikologId)
            ->with('siswa')
            ->orderBy('tanggal_konsultasi', 'desc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        // Pengajuan booking siswa yang berstatus 'menunggu'
        $pengajuanList = Konsultasi::where('id_psikolog', $psikologId)
            ->where('status_booking', 'menunggu')
            ->with('siswa')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->get();

        // Count per kategori
        $totalSlot = $allSlots->count();
        $totalTersedia = $allSlots->where('status_booking', 'tersedia')->count();
        $totalDisetujui = $allSlots->where('status_booking', 'disetujui')->count();
        $totalMenunggu = $pengajuanList->count();

        return view('Psikolog.page.kelola_jadwal', compact(
            'psikolog',
            'allSlots',
            'pengajuanList',
            'totalSlot',
            'totalTersedia',
            'totalDisetujui',
            'totalMenunggu'
        ));
    }

    public function store(Request $request)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;
        $today = now()->format('Y-m-d');

        $validated = $request->validate([
            'tanggal_konsultasi' => ['required', 'date', 'after_or_equal:' . $today],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required', 'after:waktu_mulai'],
            'link_zoom' => ['nullable', 'url', 'max:255'],
        ], [
            'tanggal_konsultasi.required' => 'Tanggal konsultasi wajib diisi.',
            'tanggal_konsultasi.after_or_equal' => 'Tidak dapat menambahkan jadwal pada hari yang sudah lewat.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
            'link_zoom.url' => 'Format tautan Zoom harus berupa URL valid.',
            'link_zoom.max' => 'Tautan Zoom maksimal 255 karakter.',
        ]);

        // Cek jika tanggal konsultasi adalah hari ini, jam mulai tidak boleh sudah lewat
        $waktuMulaiTrimmed = substr((string) $validated['waktu_mulai'], 0, 5);
        if ($validated['tanggal_konsultasi'] === $today && $waktuMulaiTrimmed < now()->format('H:i')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Waktu mulai tidak boleh menggunakan jam yang sudah terlewat hari ini.',
                ], 422);
            }
            return back()->withInput()->withErrors([
                'waktu_mulai' => 'Waktu mulai tidak boleh menggunakan jam yang sudah terlewat hari ini.',
            ]);
        }

        $konsultasi = Konsultasi::create([
            'id_psikolog' => $psikologId,
            'id_siswa' => null,
            'tanggal_konsultasi' => $validated['tanggal_konsultasi'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'status_booking' => 'tersedia',
            'link_zoom' => !empty($validated['link_zoom']) ? trim($validated['link_zoom']) : null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Slot jadwal berhasil dipublikasikan.',
                'data' => $konsultasi
            ]);
        }

        return redirect()->route('psikolog.jadwal')->with('success', 'Slot konsultasi baru berhasil ditambahkan.');
    }

    # Fungsi untuk memperbarui jadwal konsultasi dan/atau tautan Zoom
    public function update(Request $request, $id)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;
        $today = now()->format('Y-m-d');

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_psikolog', $psikologId)
            ->firstOrFail();

        if (in_array($konsultasi->status_booking, ['disetujui', 'ditolak', 'selesai'], true)) {
            $pesan = match ($konsultasi->status_booking) {
                'disetujui' => 'Slot jadwal yang sudah disetujui tidak dapat diedit lagi.',
                'ditolak' => 'Slot jadwal yang sudah ditolak tidak dapat diedit lagi.',
                default => 'Slot jadwal yang sudah selesai tidak dapat diedit lagi.',
            };

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $pesan,
                ], 422);
            }

            return redirect()->route('psikolog.jadwal')->with('error', $pesan);
        }

        $rules = [
            'link_zoom' => 'nullable|url|max:255',
        ];

        // Jika slot masih berstatus tersedia (belum dibooking), tanggal dan waktu bisa disunting
        if ($konsultasi->status_booking === 'tersedia') {
            $rules['tanggal_konsultasi'] = ['required', 'date', 'after_or_equal:' . $today];
            $rules['waktu_mulai'] = ['required'];
            $rules['waktu_selesai'] = ['required', 'after:waktu_mulai'];
        }

        $validated = $request->validate($rules, [
            'link_zoom.url' => 'Format tautan Zoom harus berupa URL valid (contoh: https://zoom.us/j/...).',
            'link_zoom.max' => 'Tautan Zoom maksimal 255 karakter.',
            'tanggal_konsultasi.required' => 'Tanggal konsultasi wajib diisi.',
            'tanggal_konsultasi.after_or_equal' => 'Tanggal konsultasi tidak boleh di hari yang sudah lewat.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ]);

        if ($konsultasi->status_booking === 'tersedia') {
            $waktuMulaiTrimmed = substr((string) $validated['waktu_mulai'], 0, 5);
            if ($validated['tanggal_konsultasi'] === $today && $waktuMulaiTrimmed < now()->format('H:i')) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Waktu mulai tidak boleh menggunakan jam yang sudah terlewat hari ini.',
                    ], 422);
                }
                return back()->withInput()->withErrors([
                    'waktu_mulai' => 'Waktu mulai tidak boleh menggunakan jam yang sudah terlewat hari ini.',
                ]);
            }
        }

        $updateData = [
            'link_zoom' => !empty($validated['link_zoom']) ? trim($validated['link_zoom']) : null,
        ];

        if ($konsultasi->status_booking === 'tersedia') {
            $updateData['tanggal_konsultasi'] = $validated['tanggal_konsultasi'];
            $updateData['waktu_mulai'] = $validated['waktu_mulai'];
            $updateData['waktu_selesai'] = $validated['waktu_selesai'];
        }

        $konsultasi->update($updateData);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Jadwal konsultasi berhasil diperbarui.',
                'data' => $konsultasi
            ]);
        }

        return redirect()->route('psikolog.jadwal')->with('success', 'Jadwal konsultasi berhasil diperbarui.');
    }

    # Fungsi untuk menyetujui pengajuan booking siswa
    public function setujui(Request $request, $id)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_psikolog', $psikologId)
            ->firstOrFail();

        // Cek apakah slot sudah memiliki link zoom sebelumnya
        $hasExistingZoom = !empty(trim($konsultasi->link_zoom ?? ''));

        // Jika belum ada tautan Zoom sama sekali, psikolog WAJIB memasukkan link Zoom dlu sebelum verifikasi
        $rules = [
            'link_zoom' => $hasExistingZoom ? 'nullable|url|max:255' : 'required|url|max:255',
        ];

        $messages = [
            'link_zoom.required' => 'Tautan Zoom wajib dicantumkan sebelum menyetujui booking karena jadwal belum memiliki tautan Zoom.',
            'link_zoom.url' => 'Format tautan Zoom harus berupa URL valid (contoh: https://zoom.us/j/...).',
            'link_zoom.max' => 'Tautan Zoom maksimal 255 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        // Ambil link zoom dari input, jika kosong fallback ke yang sudah ada (jika ada)
        $linkZoom = !empty($validated['link_zoom']) ? trim($validated['link_zoom']) : $konsultasi->link_zoom;

        if (empty($linkZoom)) {
            return back()->withErrors(['link_zoom' => 'Tautan Zoom wajib dicantumkan sebelum menyetujui jadwal booking.']);
        }

        $konsultasi->update([
            'status_booking' => 'disetujui',
            'link_zoom' => $linkZoom,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking siswa berhasil disetujui.',
                'link_zoom' => $linkZoom,
            ]);
        }

        return redirect()->route('psikolog.jadwal')->with('success', 'Booking siswa telah disetujui dan tautan Zoom berhasil disimpan.');
    }
    # Fungsi untuk menolak pengajuan booking siswa
    public function tolak(Request $request, $id)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_psikolog', $psikologId)
            ->firstOrFail();

        if ($konsultasi->status_booking !== 'menunggu') {
            $pesan = 'Hanya pengajuan booking dengan status menunggu yang dapat ditolak.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $pesan], 422);
            }
            return back()->with('error', $pesan);
        }

        $validated = $request->validate([
            'alasan_tolak' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan_tolak.required' => 'Alasan penolakan booking wajib diisi.',
            'alasan_tolak.string' => 'Format alasan penolakan tidak valid.',
            'alasan_tolak.min' => 'Alasan penolakan minimal 5 karakter agar jelas bagi siswa.',
            'alasan_tolak.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $alasan = trim($validated['alasan_tolak']);

        $konsultasi->update([
            'status_booking' => 'ditolak',
            'alasan_tolak' => $alasan,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengajuan booking ditolak.',
                'alasan_tolak' => $alasan,
            ]);
        }

        return redirect()->route('psikolog.jadwal', ['tab' => 'pengajuan'])->with('success', 'Pengajuan booking telah ditolak beserta alasannya.');
    }

    public function selesai(Request $request, $id)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_psikolog', $psikologId)
            ->firstOrFail();

        // Validasi: Konsultasi tidak bisa diselesaikan sebelum jadwal konsultasi dimulai
        $tglStr = $konsultasi->tanggal_konsultasi instanceof \Carbon\Carbon
            ? $konsultasi->tanggal_konsultasi->format('Y-m-d')
            : substr($konsultasi->tanggal_konsultasi, 0, 10);
        $waktuMulaiStr = substr($konsultasi->waktu_mulai, 0, 8);
        $jadwalMulai = \Carbon\Carbon::parse("{$tglStr} {$waktuMulaiStr}");

        if (now()->lt($jadwalMulai)) {
            $formatJadwal = $jadwalMulai->locale('id')->translatedFormat('l, d F Y') . ' pukul ' . $jadwalMulai->format('H:i') . ' WIB';
            $pesanError = 'Sesi konsultasi belum dapat diselesaikan karena waktu jadwal bimbingan belum dimulai (' . $formatJadwal . ').';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $pesanError,
                ], 422);
            }

            return back()->with('error', $pesanError);
        }

        $validated = $request->validate([
            'catatan_evaluasi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $evaluasi = $validated['catatan_evaluasi'] ?? $validated['catatan'] ?? $konsultasi->catatan_evaluasi;

        $konsultasi->update([
            'status_booking' => 'selesai',
            'catatan_evaluasi' => $evaluasi,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Sesi konsultasi ditandai selesai dan catatan evaluasi tersimpan.']);
        }

        return redirect()->route('psikolog.jadwal')->with('success', 'Sesi konsultasi telah diselesaikan dan catatan evaluasi berhasil disimpan.');
    }

    public function destroy($id)
    {
        $psikolog = $this->currentPsikolog();
        $psikologId = $psikolog->id_psikolog ?? $psikolog->id;

        $konsultasi = Konsultasi::where('id_konsultasi', $id)
            ->where('id_psikolog', $psikologId)
            ->firstOrFail();

        $konsultasi->delete();

        return redirect()->route('psikolog.jadwal')->with('success', 'Slot konsultasi berhasil dihapus.');
    }
}
