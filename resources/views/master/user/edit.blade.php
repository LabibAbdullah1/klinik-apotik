@extends('layouts.app')

@section('title', 'Ubah Akun Pengguna')
@section('page_title', 'Formulir Perubahan Data Akun')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-rose-950">Ubah Data Akun: {{ $user->nama_lengkap }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi identitas, peran hak akses, atau atur ulang kata sandi.</p>
        </div>
        <a href="{{ route('admin.user.index') }}" 
           class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
            ← Kembali ke Daftar Akun
        </a>
    </div>

    @if ($user->user_id === auth()->user()->user_id)
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start space-x-3 text-xs text-amber-900">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <span class="font-bold">Perhatian:</span> Ini adalah akun Anda sendiri yang sedang aktif. Anda tidak dapat menonaktifkan akun atau mengubah peran administrator Anda sendiri dari formulir ini demi keamanan sistem.
            </div>
        </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-rose-100 shadow-sm">
        <form method="POST" action="{{ route('admin.user.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" 
                       class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2.5 px-3 bg-rose-50/20 @error('nama_lengkap') border-red-500 @enderror" required>
                @error('nama_lengkap')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email & Peran -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                        Alamat Email (Login) <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2.5 px-3 bg-rose-50/20 @error('email') border-red-500 @enderror" required>
                    @error('email')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="peran" class="block text-xs font-bold text-slate-700 mb-1">
                        Peran Hak Akses <span class="text-rose-500">*</span>
                    </label>
                    <select id="peran" name="peran" 
                            class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2.5 px-3 bg-rose-50/20 @error('peran') border-red-500 @enderror" required>
                        <option value="admin" {{ old('peran', $user->peran) === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh)</option>
                        <option value="loket" {{ old('peran', $user->peran) === 'loket' ? 'selected' : '' }}>Petugas Loket / Pendaftaran</option>
                        <option value="dokter" {{ old('peran', $user->peran) === 'dokter' ? 'selected' : '' }}>Dokter Poliklinik (RME)</option>
                        <option value="apoteker" {{ old('peran', $user->peran) === 'apoteker' ? 'selected' : '' }}>Apoteker (Instalasi Farmasi)</option>
                        <option value="manajemen" {{ old('peran', $user->peran) === 'manajemen' ? 'selected' : '' }}>Manajemen / Eksekutif (Laporan Masked)</option>
                    </select>
                    @error('peran')
                        <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Password Baru (Opsional) -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1">
                    Ganti Kata Sandi (Opsional)
                </label>
                <input type="password" id="password" name="password" 
                       placeholder="Kosongkan jika tidak ingin mengubah kata sandi..."
                       class="w-full text-xs rounded-xl border-rose-200 focus:border-rose-500 focus:ring-rose-500 py-2.5 px-3 bg-rose-50/20 @error('password') border-red-500 @enderror">
                <p class="text-[11px] text-slate-400 mt-1">Hanya isi bidang ini bila Anda ingin mengatur ulang kata sandi pengguna.</p>
                @error('password')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Akun -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Status Akun</label>
                <div class="flex items-center space-x-6">
                    <label class="inline-flex items-center space-x-2 text-xs font-medium text-slate-700 cursor-pointer">
                        <input type="radio" name="is_aktif" value="1" {{ old('is_aktif', (string)(int)$user->is_aktif) == '1' ? 'checked' : '' }}
                               class="text-rose-600 focus:ring-rose-500">
                        <span>Aktif (Dapat Login Langsung)</span>
                    </label>
                    <label class="inline-flex items-center space-x-2 text-xs font-medium text-slate-700 cursor-pointer">
                        <input type="radio" name="is_aktif" value="0" {{ old('is_aktif', (string)(int)$user->is_aktif) == '0' ? 'checked' : '' }}
                               class="text-rose-600 focus:ring-rose-500">
                        <span>Nonaktif (Akses Ditangguhkan)</span>
                    </label>
                </div>
                @error('is_aktif')
                    <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="pt-4 border-t border-rose-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.user.index') }}" 
                   class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md shadow-rose-600/20 transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
