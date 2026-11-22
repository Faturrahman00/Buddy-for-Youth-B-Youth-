<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    /**
     * Dapatkan admin yang sedang login.
     */
    protected function currentAdmin(): ?Admin
    {
        return Auth::guard('admin')->user() ?? Auth::user();
    }

    /**
     * Tampilkan halaman profil admin.
     */
    public function index()
    {
        $admin = $this->currentAdmin();
        return view('Admin.page.profil', compact('admin'));
    }

    /**
     * Simpan perubahan profil admin ke database.
     */
    public function update(Request $request)
    {
        $admin = $this->currentAdmin();
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Sesi login admin tidak valid.'], 401);
        }

        $adminId = $admin->id_admin ?? $admin->getKey();

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admin,email,' . $adminId . ',id_admin|unique:siswa,email|unique:psikolog,email',
            'jenis_kelamin' => 'nullable|string|in:Laki-laki,Perempuan',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        $admin->nama = $validated['nama'];
        $admin->email = $validated['email'];
        if (array_key_exists('jenis_kelamin', $validated)) {
            $admin->jenis_kelamin = $validated['jenis_kelamin'] ?: null;
        }
        $admin->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Profil admin berhasil diperbarui.',
                'data' => [
                    'nama' => $admin->nama,
                    'email' => $admin->email,
                    'jenis_kelamin' => $admin->jenis_kelamin ?? 'Belum diatur',
                ]
            ]);
        }

        return redirect()->route('admin.profil')->with('success', 'Profil admin berhasil diperbarui.');
    }
}
