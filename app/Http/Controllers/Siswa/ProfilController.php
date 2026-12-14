<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    /**
     * Dapatkan siswa yang sedang login.
     */
    protected function currentSiswa(): ?Siswa
    {
        return Auth::guard('siswa')->user() ?? Auth::user();
    }

    /**
     * Tampilkan halaman profil siswa.
     */
    public function index()
    {
        $siswa = $this->currentSiswa();
        return view('Siswa.page.profil', compact('siswa'));
    }

    /**
     * Simpan perubahan profil siswa ke database.
     */
    public function update(Request $request)
    {
        $siswa = $this->currentSiswa();
        if (!$siswa) {
            return response()->json(['success' => false, 'message' => 'Sesi login tidak valid.'], 401);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:siswa,email,' . $siswa->id_siswa . ',id_siswa|unique:admin,email|unique:psikolog,email',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'sekolah' => 'required|string|max:100',
            'kelas' => 'required|in:Kelas 10,Kelas 11,Kelas 12',
            'no_telepon' => ['nullable', 'regex:/^[0-9]+$/', 'digits_between:8,15'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'sekolah.required' => 'Asal sekolah wajib diisi.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'kelas.in' => 'Kelas harus Kelas 10, Kelas 11, atau Kelas 12.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka (tanpa huruf atau simbol).',
            'no_telepon.digits_between' => 'Nomor telepon harus terdiri dari 8 hingga 15 digit angka.',
        ]);

        $noTelepon = isset($validated['no_telepon']) && $validated['no_telepon'] !== ''
            ? (int) $validated['no_telepon']
            : null;

        $siswa->update([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'sekolah' => $validated['sekolah'],
            'kelas' => $validated['kelas'],
            'no_telepon' => $noTelepon,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui.',
                'data' => [
                    'nama' => $siswa->nama,
                    'email' => $siswa->email,
                    'jenis_kelamin' => $siswa->jenis_kelamin,
                    'sekolah' => $siswa->sekolah,
                    'kelas' => $siswa->kelas,
                    'no_telepon' => $siswa->no_telepon,
                    'initials' => strtoupper(substr($siswa->nama, 0, 2)),
                ]
            ]);
        }

        return redirect()->route('siswa.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
