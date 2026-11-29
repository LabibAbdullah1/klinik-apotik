<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\AuditLogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun pengguna klinik beserta filter peran dan status.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Filter pencarian nama atau email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter peran
        if ($peran = $request->input('peran')) {
            $query->where('peran', $peran);
        }

        // Filter status keaktifan
        if ($request->has('status') && $request->input('status') !== '') {
            $query->where('is_aktif', (bool) $request->input('status'));
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Ringkasan statistik akun
        $totalPengguna = User::count();
        $totalAdmin = User::where('peran', 'admin')->count();
        $totalDokterNakes = User::whereIn('peran', ['dokter', 'apoteker'])->count();
        $totalAktif = User::where('is_aktif', true)->count();

        return view('master.user.index', compact(
            'users',
            'totalPengguna',
            'totalAdmin',
            'totalDokterNakes',
            'totalAktif'
        ));
    }

    /**
     * Menampilkan formulir penambahan akun pengguna baru.
     */
    public function create(): View
    {
        return view('master.user.create');
    }

    /**
     * Menyimpan data akun pengguna baru ke database.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        // Pencatatan jejak audit
        AuditLogAktivitas::create([
            'waktu_log' => now(),
            'nama_tabel' => 'users',
            'aksi' => 'INSERT',
            'record_id' => (string) $user->user_id,
            'user_db' => auth()->user()->email,
            'keterangan' => "Administrator membuat akun pengguna baru: {$user->nama_lengkap} ({$user->email}) dengan peran {$user->peran}.",
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', "Akun pengguna {$user->nama_lengkap} berhasil dibuat.");
    }

    /**
     * Menampilkan formulir penyuntingan akun pengguna.
     */
    public function edit(User $user): View
    {
        return view('master.user.edit', compact('user'));
    }

    /**
     * Memperbarui data akun pengguna yang ada.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        // Cegah administrator menonaktifkan atau mengubah peran akunnya sendiri
        if ($user->user_id === auth()->user()->user_id) {
            if (! $validated['is_aktif']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat menonaktifkan akun administrator Anda sendiri demi keamanan sistem.');
            }
            if ($validated['peran'] !== 'admin') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri saat sedang masuk.');
            }
        }

        // Perbarui kata sandi jika diisi
        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        // Pencatatan jejak audit
        AuditLogAktivitas::create([
            'waktu_log' => now(),
            'nama_tabel' => 'users',
            'aksi' => 'UPDATE',
            'record_id' => (string) $user->user_id,
            'user_db' => auth()->user()->email,
            'keterangan' => "Administrator memperbarui data akun pengguna: {$user->nama_lengkap} ({$user->email}).",
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', "Data akun {$user->nama_lengkap} berhasil diperbarui.");
    }

    /**
     * Mengubah status aktif/nonaktif akun pengguna secara cepat.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->user_id === auth()->user()->user_id) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menonaktifkan akun administrator yang sedang aktif digunakan.');
        }

        $newStatus = ! $user->is_aktif;
        $user->update(['is_aktif' => $newStatus]);

        $statusText = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        // Pencatatan jejak audit
        AuditLogAktivitas::create([
            'waktu_log' => now(),
            'nama_tabel' => 'users',
            'aksi' => 'UPDATE',
            'record_id' => (string) $user->user_id,
            'user_db' => auth()->user()->email,
            'keterangan' => "Administrator mengubah status akun {$user->email} menjadi {$statusText}.",
        ]);

        return redirect()->back()
            ->with('success', "Akun {$user->nama_lengkap} berhasil {$statusText}.");
    }
}
