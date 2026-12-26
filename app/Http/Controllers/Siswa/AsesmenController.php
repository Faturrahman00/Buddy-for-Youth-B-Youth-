<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DataAkademik;
use App\Models\ProgramStudi;
use App\Models\Rekomendasi;
use App\Models\SoalAsesmen;
use App\Services\AsesmenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AsesmenController extends Controller
{
    protected AsesmenAIService $aiService;

    public function __construct(AsesmenAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Dapatkan siswa yang sedang login.
     */
    protected function currentSiswa()
    {
        return Auth::guard('siswa')->user() ?? Auth::user();
    }

    /**
     * Tampilan utama halaman asesmen dan rekomendasi siswa.
     */
    public function index(Request $request)
    {
        $user = $this->currentSiswa();
        $siswaId = $user->id_siswa ?? $user->id;

        // Ambil bank soal asesmen
        $soals = SoalAsesmen::bankSoal()
            ->orderBy('id_asesmen')
            ->get();

        // Ambil data akademik / nilai rapor siswa (rata-rata dari semester yang diisi)
        $dataAkademikList = DataAkademik::where('id_siswa', $siswaId)->get();
        $raportGrades = [];
        $mapelGroups = [];
        foreach ($dataAkademikList as $da) {
            $key = $da->mata_pelajaran;
            $normKey = ($key === 'MTK' || stripos($key, 'Matematika') !== false) ? 'MTK' : $key;
            $val = (float) $da->rata_rata_nilai;
            if ($val > 0) {
                $mapelGroups[$normKey][] = $val;
            }
        }
        foreach ($mapelGroups as $mKey => $vals) {
            $avgVal = round(array_sum($vals) / count($vals), 1);
            $raportGrades[$mKey] = $avgVal;
            if ($mKey === 'MTK') {
                $raportGrades['Matematika'] = $avgVal;
            }
        }

        // Ambil asesmen spesifik berdasarkan id (jika diminta) atau asesmen terakhir yang selesai
        $targetAsesmen = null;
        if ($request->filled('id')) {
            $targetAsesmen = SoalAsesmen::where('id_siswa', $siswaId)
                ->selesaiSiswa()
                ->where('id_asesmen', $request->query('id'))
                ->with(['rekomendasi.programStudi'])
                ->first();
        }

        $latestAsesmen = $targetAsesmen ?? SoalAsesmen::where('id_siswa', $siswaId)
            ->selesaiSiswa()
            ->with(['rekomendasi.programStudi'])
            ->latest('tanggal')
            ->first();

        $draftRecord = SoalAsesmen::where('id_siswa', $siswaId)
            ->draftSiswa()
            ->latest('updated_at')
            ->first();
        $draftAsesmen = SoalAsesmen::parseDraftPayload($draftRecord);

        return view('Siswa.page.asesmen_rekomendasi', [
            'soals' => $soals,
            'siswaId' => $siswaId,
            'dataAkademik' => $dataAkademikList->first(),
            'raportGrades' => $raportGrades,
            'latestAsesmen' => $latestAsesmen,
            'draftAsesmen' => $draftAsesmen,
            'riasecInfo' => AsesmenAIService::RIASEC_INFO,
            'title' => 'Asesmen & Rekomendasi Program Studi — Buddy For Youth (B-Youth)',
            'pageTitle' => 'Asesmen Minat & Rekomendasi Prodi',
            'active' => 'asesmen',
        ]);
    }

    /**
     * Simpan atau perbarui draft jawaban asesmen siswa (tanpa perlu seluruh soal selesai).
     */
    public function saveDraft(Request $request)
    {
        $validated = $request->validate([
            'jawaban' => 'nullable|array',
            'jawaban.*' => 'integer|min:1|max:5',
            'current_index' => 'nullable|integer|min:0',
            'use_raport' => 'nullable',
        ]);

        $user = $this->currentSiswa();
        $siswaId = $user->id_siswa ?? $user->id;

        $cleanAnswers = [];
        foreach ($validated['jawaban'] ?? [] as $key => $value) {
            $intVal = (int) $value;
            if ($intVal >= 1 && $intVal <= 5) {
                $cleanAnswers[(string) $key] = $intVal;
            }
        }

        $currentIndex = max(0, (int) ($validated['current_index'] ?? 0));
        $useRaport = filter_var($request->input('use_raport', false), FILTER_VALIDATE_BOOLEAN);
        $totalTerjawab = count($cleanAnswers);

        $payload = [
            'jawaban' => $cleanAnswers,
            'current_index' => $currentIndex,
            'use_raport' => $useRaport,
            'total_terjawab' => $totalTerjawab,
            'last_saved_at' => now()->toIso8601String(),
        ];

        $draft = SoalAsesmen::where('id_siswa', $siswaId)
            ->draftSiswa()
            ->latest('updated_at')
            ->first();

        $draftData = [
            'tanggal' => now(),
            'pertanyaan' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'tipe_riasec' => 'DRAFT ('.$totalTerjawab.'/42)',
        ];

        if ($draft) {
            $draft->update($draftData);
        } else {
            $draft = SoalAsesmen::create(array_merge(['id_siswa' => $siswaId], $draftData));
        }

        return response()->json([
            'success' => true,
            'message' => 'Draft soal asesmen berhasil disimpan.',
            'draft' => SoalAsesmen::parseDraftPayload($draft),
        ]);
    }

    /**
     * Hapus draft asesmen siswa (saat siswa memilih mulai ulang dari awal).
     */
    public function deleteDraft()
    {
        $user = $this->currentSiswa();
        $siswaId = $user->id_siswa ?? $user->id;

        SoalAsesmen::where('id_siswa', $siswaId)
            ->draftSiswa()
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Draft asesmen berhasil dihapus.',
        ]);
    }

    /**
     * Submit jawaban 42 soal, proses AI matching RIASEC, dan simpan rekomendasi.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array|min:1',
            'use_raport' => 'nullable|boolean',
            'raport_grades' => 'nullable|array',
        ]);

        $user = $this->currentSiswa();
        $siswaId = $user->id_siswa ?? $user->id;
        $answers = $request->input('jawaban', []);
        $useRaport = filter_var($request->input('use_raport', false), FILTER_VALIDATE_BOOLEAN);
        $raportGrades = $request->input('raport_grades', []);

        // 1. Jalankan AI Engine
        $aiResult = $this->aiService->processAssessment($answers, $raportGrades, $useRaport);
        $riasecResult = $aiResult['riasec_result'];
        $recommendations = $aiResult['recommendations'];
        $topTypesInfo = $aiResult['top_types_info'] ?? [];
        $inferenceTrace = $aiResult['inference_trace'] ?? [];
        $aiEngineName = $aiResult['ai_engine'] ?? 'Python Forward Chaining & Collaborative Filtering';

        // 2. Nilai rapor disinkronkan dari data_akademik (tidak meng-overwrite nilai rinci yang sudah ada)
        if ($useRaport && ! empty($raportGrades) && is_array($raportGrades)) {
            foreach ($raportGrades as $mapel => $nilai) {
                if (is_numeric($nilai) && (float)$nilai > 0) {
                    $scoreVal = (float) $nilai;
                    $exists = DataAkademik::where('id_siswa', $siswaId)
                        ->where(function ($q) use ($mapel) {
                            $q->where('mata_pelajaran', $mapel);
                            if ($mapel === 'MTK') $q->orWhere('mata_pelajaran', 'Matematika');
                            if ($mapel === 'Matematika') $q->orWhere('mata_pelajaran', 'MTK');
                        })
                        ->exists();

                    if (! $exists) {
                        DataAkademik::create([
                            'id_siswa' => $siswaId,
                            'mapel_semester' => 'Semester 5',
                            'mata_pelajaran' => $mapel,
                            'pengetahuan' => $scoreVal,
                            'keterampilan' => $scoreVal,
                            'rata_rata_nilai' => $scoreVal,
                        ]);
                    }
                }
            }
        }

        // 3. Susun narasi profil asesmen
        $topTypesNames = [];
        foreach ($riasecResult['top_types'] as $type) {
            if (isset(AsesmenAIService::RIASEC_INFO[$type])) {
                $info = AsesmenAIService::RIASEC_INFO[$type];
                $topTypesNames[] = $info['name'].' ('.$type.')';
            }
        }

        $ringkasanProfilAsesmen = 'Profil asesmen Holland RIASEC menunjukkan dominasi pada tipe '.implode(', ', $topTypesNames).' ('.$riasecResult['holland_code'].'). Karakteristik utama berfokus pada '.implode('; ', array_map(fn ($t) => $t['headline'], $topTypesInfo)).', dengan arah prospek karier potensial seperti '.implode(', ', array_slice($topTypesInfo[0]['karier'] ?? [], 0, 4)).'.';
        $karakteristikText = 'Karakteristik kepribadian & cara kerja: '.implode('; ', array_map(fn ($t) => $t['headline'], $topTypesInfo)).'.';
        $prospekText = 'Arah karier yang relevan: '.implode(', ', array_slice($topTypesInfo[0]['karier'] ?? [], 0, 4)).'.';

        // 4. Simpan transaksi Asesmen ke Database
        DB::beginTransaction();
        try {
            $asesmen = SoalAsesmen::create([
                'id_siswa' => $siswaId,
                'tanggal' => now(),
                'pertanyaan' => $ringkasanProfilAsesmen,
                'tipe_riasec' => $riasecResult['holland_code'],
            ]);

            // Simpan top 3 rekomendasi program studi ke tabel rekomendasi
            $savedRecs = array_slice($recommendations, 0, 3);
            foreach ($savedRecs as $rec) {
                $prodiId = $rec['prodi_id'] ?? $rec['id_prodi'] ?? null;
                if (! $prodiId && ! empty($rec['kode_prodi'])) {
                    $prodiId = ProgramStudi::where('kode_prodi', $rec['kode_prodi'])->value('id_prodi');
                }
                if (! $prodiId && ! empty($rec['nama_prodi'])) {
                    $prodiId = ProgramStudi::where('nama_prodi', $rec['nama_prodi'])->value('id_prodi');
                }
                if (! $prodiId) {
                    $firstProdi = ProgramStudi::first();
                    $prodiId = $firstProdi ? $firstProdi->id_prodi : 1;
                }

                Rekomendasi::create([
                    'id_asesmen' => $asesmen->id_asesmen,
                    'id_prodi' => $prodiId,
                    'skor' => $rec['skor'],
                    'alasan' => $rec['alasan'],
                    'prospek_karier' => $rec['prospek_karier'] ?? null,
                ]);
            }

            // Hapus draft asesmen siswa setelah berhasil diselesaikan
            SoalAsesmen::where('id_siswa', $siswaId)
                ->draftSiswa()
                ->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'ai_engine' => $aiEngineName,
                'message' => 'Asesmen berhasil diselesaikan.',
                'asesmen_id' => $asesmen->id_asesmen,
                'riasec_result' => $riasecResult,
                'top_types_info' => $topTypesInfo,
                'recommendations' => array_slice($recommendations, 0, 3),
                'inference_trace' => $inferenceTrace,
                'use_raport' => $useRaport,
                'raport_grades' => $useRaport ? $raportGrades : null,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses hasil asesmen: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Tampilan Riwayat Asesmen Siswa.
     */
    public function riwayat()
    {
        $user = $this->currentSiswa();
        $siswaId = $user->id_siswa ?? $user->id;

        $riwayats = SoalAsesmen::where('id_siswa', $siswaId)
            ->with([
                'rekomendasi' => fn ($q) => $q->orderByDesc('skor'),
                'rekomendasi.programStudi',
            ])
            ->latest('tanggal')
            ->orderByDesc('id_asesmen')
            ->paginate(8);

        $totalSesi = SoalAsesmen::where('id_siswa', $siswaId)->count();
        $totalSelesai = SoalAsesmen::where('id_siswa', $siswaId)->selesaiSiswa()->count();

        // Ambil rekomendasi teratas (skor tertinggi) dari asesmen selesai terbaru siswa
        $mostFrequentProdi = 'Belum Ada';
        $latestSelesaiAsesmen = SoalAsesmen::where('id_siswa', $siswaId)
            ->selesaiSiswa()
            ->latest('tanggal')
            ->orderByDesc('id_asesmen')
            ->first();

        if ($latestSelesaiAsesmen) {
            $topProdi = Rekomendasi::where('id_asesmen', $latestSelesaiAsesmen->id_asesmen)
                ->with('programStudi')
                ->orderByDesc('skor')
                ->first();

            if ($topProdi && $topProdi->programStudi) {
                $mostFrequentProdi = $topProdi->programStudi->nama_prodi;
            }
        }

        return view('Siswa.page.riwayat_asesmen', [
            'riwayats' => $riwayats,
            'totalSesi' => $totalSesi,
            'totalSelesai' => $totalSelesai,
            'mostFrequentProdi' => $mostFrequentProdi,
            'riasecInfo' => AsesmenAIService::RIASEC_INFO,
            'title' => 'Riwayat Asesmen — Buddy For Youth (B-Youth)',
            'pageTitle' => 'Riwayat Asesmen Siswa',
            'active' => 'riwayat-asesmen',
        ]);
    }
}
