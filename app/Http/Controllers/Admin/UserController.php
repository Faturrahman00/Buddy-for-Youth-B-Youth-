<?php
# Controller yang menangani semua hal yang berkaitan dengan data pengguna
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $roleFilter = $request->filled('role') && $request->role !== 'Semua Role' ? strtolower($request->role) : null;
        $statusFilter = $request->filled('status') && $request->status !== 'Semua Status' ? $request->status : null;
        $search = $request->search;

        $items = collect();

        // Ambil data Psikolog (jika roleFilter null atau roleFilter === 'psikolog')
        if (! $roleFilter || $roleFilter === 'psikolog') {
            $q = Psikolog::query();
            if ($search) {
                $q->where(fn($sq) => $sq->where('nama', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            }
            if ($statusFilter) {
                $q->where('status', $statusFilter);
            }
            $psikologs = $q->latest()->get()->map(function ($p) {
                $p->id = 'PSI-' . $p->id_psikolog;
                $p->real_id = $p->id_psikolog;
                $p->role = 'psikolog';
                $p->name = $p->nama;
                return $p;
            });
            $items = $items->concat($psikologs);
        }

        // Ambil data Siswa (jika roleFilter null atau roleFilter === 'siswa')
        if (! $roleFilter || $roleFilter === 'siswa') {
            $q = Siswa::query();
            if ($search) {
                $q->where(fn($sq) => $sq->where('nama', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            }
            if ($statusFilter) {
                $q->where('status', $statusFilter);
            }
            $siswas = $q->latest()->get()->map(function ($s) {
                $s->id = 'SIS-' . $s->id_siswa;
                $s->real_id = $s->id_siswa;
                $s->role = 'siswa';
                $s->name = $s->nama;
                return $s;
            });
            $items = $items->concat($siswas);
        }

        // Pagination manual untuk koleksi gabungan
        $page = LengthAwarePaginator::resolveCurrentPage('page');
        $perPage = 10;
        $paginated = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        return view('Admin.page.kelola_pengguna', [
            'users' => $paginated,
            'title' => 'Kelola Akun Pengguna — Admin B-Youth',
            'pageTitle' => 'Kelola Akun Pengguna',
            'active' => 'kelola-pengguna',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:admin,email|unique:psikolog,email|unique:siswa,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:psikolog,siswa',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'required_if:role,siswa|nullable|in:Kelas 10,Kelas 11,Kelas 12',
            'status' => 'required|in:Aktif,Nonaktif',
            'no_telepon' => ['nullable', 'regex:/^[0-9]+$/', 'digits_between:8,15'],
            'spesialisasi' => 'nullable|string|max:150',
        ], [
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'kelas.required_if' => 'Kelas wajib dipilih untuk akun siswa.',
            'kelas.in' => 'Kelas harus Kelas 10, Kelas 11, atau Kelas 12.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka (tanpa huruf atau simbol).',
            'no_telepon.digits_between' => 'Nomor telepon harus terdiri dari 8 hingga 15 digit angka.',
        ]);

        $hashedPassword = Hash::make($validated['password']);
        $noTelepon = isset($validated['no_telepon']) && $validated['no_telepon'] !== ''
            ? (int) $validated['no_telepon']
            : null;

        if ($validated['role'] === 'psikolog') {
            Psikolog::create([
                'nama' => $validated['name'],
                'email' => $validated['email'],
                'kata_sandi' => $hashedPassword,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'status' => $validated['status'],
                'no_telepon' => $noTelepon,
                'spesialisasi' => $validated['spesialisasi'] ?? null,
            ]);
        } else {
            Siswa::create([
                'nama' => $validated['name'],
                'email' => $validated['email'],
                'kata_sandi' => $hashedPassword,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'sekolah' => 'Umum',
                'kelas' => $validated['kelas'],
                'status' => $validated['status'],
                'no_telepon' => $noTelepon,
            ]);
        }

        return redirect()->route('admin.pengguna')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:psikolog,siswa',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'required_if:role,siswa|nullable|in:Kelas 10,Kelas 11,Kelas 12',
            'status' => 'required|in:Aktif,Nonaktif',
            'no_telepon' => ['nullable', 'regex:/^[0-9]+$/', 'digits_between:8,15'],
            'spesialisasi' => 'nullable|string|max:150',
        ], [
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'kelas.required_if' => 'Kelas wajib dipilih untuk akun siswa.',
            'kelas.in' => 'Kelas harus Kelas 10, Kelas 11, atau Kelas 12.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka (tanpa huruf atau simbol).',
            'no_telepon.digits_between' => 'Nomor telepon harus terdiri dari 8 hingga 15 digit angka.',
        ]);

        // Cari user di tabel sesuai prefix atau cari di kedua tabel
        $targetUser = null;
        if (str_starts_with($id, 'PSI-')) {
            $targetUser = Psikolog::find(substr($id, 4));
        } elseif (str_starts_with($id, 'SIS-')) {
            $targetUser = Siswa::find(substr($id, 4));
        } else {
            $targetUser = Psikolog::find($id) ?? Siswa::find($id);
        }

        if ($targetUser) {
            $targetUser->nama = $validated['name'];
            $targetUser->email = $validated['email'];
            $targetUser->jenis_kelamin = $validated['jenis_kelamin'];
            $targetUser->status = $validated['status'];
            if (!empty($validated['password'])) {
                $targetUser->kata_sandi = Hash::make($validated['password']);
            }
            if ($targetUser instanceof Siswa && !empty($validated['kelas'])) {
                $targetUser->kelas = $validated['kelas'];
            }
            if ($targetUser instanceof Psikolog || $targetUser instanceof Siswa) {
                $targetUser->no_telepon = isset($validated['no_telepon']) && $validated['no_telepon'] !== ''
                    ? (int) $validated['no_telepon']
                    : null;
            }
            if ($targetUser instanceof Psikolog) {
                $targetUser->spesialisasi = $validated['spesialisasi'] ?? null;
            }
            $targetUser->save();
        }

        return redirect()->route('admin.pengguna')->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (str_starts_with($id, 'ADM-')) {
            return redirect()->route('admin.pengguna')->with('error', 'Akun admin tidak dapat dihapus dari halaman ini.');
        } elseif (str_starts_with($id, 'PSI-')) {
            Psikolog::destroy(substr($id, 4));
        } elseif (str_starts_with($id, 'SIS-')) {
            Siswa::destroy(substr($id, 4));
        } else {
            Psikolog::destroy($id) || Siswa::destroy($id);
        }

        return redirect()->route('admin.pengguna')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
