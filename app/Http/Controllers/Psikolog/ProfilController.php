<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    protected function currentPsikolog(): ?Psikolog
    {
        return Auth::guard('psikolog')->user() ?? Auth::user();
    }

    public function index()
    {
        $psikolog = $this->currentPsikolog();
        return view('Psikolog.page.profil', compact('psikolog'));
    }

    public function update(Request $request)
    {
        $psikolog = $this->currentPsikolog();
        if (!$psikolog) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:psikolog,email,' . $psikolog->id_psikolog . ',id_psikolog|unique:siswa,email|unique:admin,email',
            'no_sip' => 'nullable|string|max:50',
            'no_telepon' => ['nullable', 'regex:/^[0-9]+$/', 'digits_between:8,15'],
            'pendidikan_terakhir' => 'nullable|string|max:150',
            'spesialisasi' => 'nullable|string|max:150',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        ], [
            'nama.required' => 'Nama lengkap dan gelar wajib diisi.',
            'email.required' => 'Email resmi wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka (tanpa huruf atau simbol).',
            'no_telepon.digits_between' => 'Nomor telepon harus terdiri dari 8 hingga 15 digit angka.',
        ]);

        $validated['no_telepon'] = isset($validated['no_telepon']) && $validated['no_telepon'] !== ''
            ? (int) $validated['no_telepon']
            : null;

        $psikolog->update($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil psikolog berhasil diperbarui.',
                'data' => $psikolog
            ]);
        }

        return redirect()->route('psikolog.profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
