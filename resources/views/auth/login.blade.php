@extends('layouts.auth')

@section('title', 'Masuk ke Sistem')

@section('content')
<div class="bg-white py-8 px-6 shadow-xl shadow-rose-950/5 rounded-3xl border border-rose-100 sm:px-10">
    <div class="border-b border-rose-100 pb-5 mb-6">
        <h2 class="text-xl font-bold text-rose-950">Autentikasi Pengguna</h2>
        <p class="text-xs text-slate-500 mt-1">Silakan masukkan email dan kata sandi operasional Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-rose-600" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-semibold text-rose-900">Kendala Autentikasi</h3>
                    <div class="mt-1 text-xs text-rose-700">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-5" x-data="{ email: '{{ old('email') }}', password: '' }">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-rose-950">
                Alamat Email Sistem
            </label>
            <div class="mt-1.5 relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                </div>
                <input id="email" name="email" type="email" autocomplete="email" required
                    x-model="email"
                    class="block w-full pl-11 pr-4 py-3 rounded-xl border border-rose-200 text-rose-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-sm transition"
                    placeholder="nama@klinikpekanbaru.id">
            </div>
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-rose-950">
                Kata Sandi
            </label>
            <div class="mt-1.5 relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    x-model="password"
                    class="block w-full pl-11 pr-4 py-3 rounded-xl border border-rose-200 text-rose-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-sm transition"
                    placeholder="••••••••">
            </div>
        </div>

        <div class="flex items-center justify-between text-xs">
            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox"
                    class="h-4 w-4 text-rose-600 focus:ring-rose-500 border-rose-300 rounded">
                <label for="remember" class="ml-2 block text-slate-600">
                    Ingat sesi browser ini
                </label>
            </div>
            <span class="text-rose-700 font-medium hover:underline cursor-pointer" onclick="Swal.fire({title: 'Bantuan Masuk', text: 'Silakan hubungi Administrator IT Klinik jika lupa kata sandi.', icon: 'info', confirmButtonColor: '#E11D48'})">
                Lupa sandi?
            </span>
        </div>

        <div>
            <button type="submit"
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-rose-600/20 text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 transition">
                Masuk ke Aplikasi
            </button>
        </div>

        <!-- Quick Demo Switcher -->
        <div class="pt-5 border-t border-rose-100">
            <p class="text-xs font-semibold text-rose-900 mb-2.5 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
                Akses Demo Cepat (Pilih Peran Pengguna):
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                <button type="button" 
                    @click="email = 'admin@klinikpekanbaru.id'; password = 'password123'"
                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-900 font-medium text-left transition">
                    👑 <strong>Admin</strong>
                    <div class="text-[10px] text-slate-500 truncate">admin@klinikpekanbaru.id</div>
                </button>
                <button type="button" 
                    @click="email = 'loket1@klinikpekanbaru.id'; password = 'password123'"
                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-900 font-medium text-left transition">
                    🎫 <strong>Loket</strong>
                    <div class="text-[10px] text-slate-500 truncate">loket1@klinikpekanbaru.id</div>
                </button>
                <button type="button" 
                    @click="email = 'dr.amirul@klinikpekanbaru.id'; password = 'password123'"
                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-900 font-medium text-left transition">
                    🩺 <strong>Dokter</strong>
                    <div class="text-[10px] text-slate-500 truncate">dr.amirul@klinikpekanbaru.id</div>
                </button>
                <button type="button" 
                    @click="email = 'apt.melati@klinikpekanbaru.id'; password = 'password123'"
                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-900 font-medium text-left transition">
                    💊 <strong>Apoteker</strong>
                    <div class="text-[10px] text-slate-500 truncate">apt.melati@klinikpekanbaru.id</div>
                </button>
                <button type="button" 
                    @click="email = 'manajemen@klinikpekanbaru.id'; password = 'password123'"
                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-900 font-medium text-left transition col-span-2 sm:col-span-1">
                    📊 <strong>Manajemen</strong>
                    <div class="text-[10px] text-slate-500 truncate">manajemen@klinikpekanbaru.id</div>
                </button>
            </div>
            <p class="text-[10px] text-slate-400 mt-2 text-center">Kata sandi seluruh akun demo: <code class="bg-rose-100/70 px-1 py-0.5 rounded text-rose-900 font-mono">password123</code></p>
        </div>
    </form>
</div>
@endsection
