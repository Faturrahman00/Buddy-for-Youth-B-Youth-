<?php
# Controller yang menangani semua hal yang berkaitan dengan data asesmen
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SoalAsesmen;
use Illuminate\Http\Request;

class AsesmenController extends Controller
{
    public function index(Request $request)
    {
        $dimensi = strtoupper((string) $request->query('dimensi', $request->query('kategori', 'SEMUA')));

        $query = SoalAsesmen::whereNull('id_siswa');
        if ($dimensi !== 'SEMUA') {
            $query->where('tipe_riasec', 'LIKE', substr($dimensi, 0, 1).'%');
        }
        $soals = $query->orderBy('id_asesmen')->get();
        $totalBankSoal = SoalAsesmen::whereNull('id_siswa')->count();

        return view('Admin.page.kelola_asesmen', [
            'soals' => $soals,
            'totalBankSoal' => $totalBankSoal,
            'dimensiAktif' => $dimensi,
            'kategoriAktif' => $dimensi,
            'title' => 'Kelola Bank Soal Asesmen — Admin B-Youth',
            'pageTitle' => 'Kelola Bank Soal Asesmen',
            'active' => 'kelola-asesmen',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'tipe_riasec' => 'nullable|string|max:25',
        ]);

        $kategoriMap = [
            'R' => 'R - Realistic',
            'I' => 'I - Investigative',
            'A' => 'A - Artistic',
            'S' => 'S - Social',
            'E' => 'E - Enterprising',
            'C' => 'C - Conventional',
        ];
        $inputVal = trim($validated['tipe_riasec'] ?? 'R - Realistic');
        $firstChar = strtoupper(substr($inputVal, 0, 1));
        $tipeRiasec = $kategoriMap[$firstChar] ?? $inputVal;

        $soal = SoalAsesmen::create([
            'tipe_riasec' => $tipeRiasec,
            'pertanyaan' => $validated['pertanyaan'],
            'tanggal' => now(),
        ]);

        return redirect()->route('admin.asesmen')
            ->with('success', 'Soal asesmen #'.$soal->id_asesmen.' berhasil ditambahkan.');
    }

    public function update(Request $request, SoalAsesmen $soal)
    {
        abort_if(! is_null($soal->id_siswa), 404);

        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'tipe_riasec' => 'nullable|string|max:25',
        ]);

        $kategoriMap = [
            'R' => 'R - Realistic',
            'I' => 'I - Investigative',
            'A' => 'A - Artistic',
            'S' => 'S - Social',
            'E' => 'E - Enterprising',
            'C' => 'C - Conventional',
        ];
        $inputVal = trim($validated['tipe_riasec'] ?? ($soal->tipe_riasec ?? 'R - Realistic'));
        $firstChar = strtoupper(substr($inputVal, 0, 1));
        $tipeRiasec = $kategoriMap[$firstChar] ?? $inputVal;

        $soal->update([
            'pertanyaan' => $validated['pertanyaan'],
            'tipe_riasec' => $tipeRiasec,
        ]);

        return redirect()->route('admin.asesmen')
            ->with('success', 'Soal asesmen berhasil diperbarui.');
    }

    public function destroy(SoalAsesmen $soal)
    {
        abort_if(! is_null($soal->id_siswa), 404);

        $soal->delete();

        return redirect()->route('admin.asesmen')->with('success', 'Soal asesmen berhasil dihapus.');
    }
}
