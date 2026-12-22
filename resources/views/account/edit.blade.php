@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 w-full space-y-6">

    <div>
        <a href="{{ route('dashboard') }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1.5 mb-2">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Pengaturan Akun</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kelola identitas profil dan keamanan password akun DevDocs Anda.</p>
    </div>

    <!-- Profile Summary Card -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-12 h-12 rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-100 font-semibold text-base flex items-center justify-center shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 truncate">{{ $user->name }}</h2>
                    <span class="text-[10px] font-medium uppercase tracking-wider px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate mt-0.5">{{ $user->email }}</p>
            </div>
        </div>

        <div class="flex items-center gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-zinc-200 dark:border-zinc-800 text-xs text-zinc-500 dark:text-zinc-400 shrink-0">
            <div class="text-center">
                <div class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $user->projects_count }}</div>
                <div class="text-[11px]">Proyek</div>
            </div>
            <div class="w-px h-7 bg-zinc-200 dark:bg-zinc-800"></div>
            <div class="text-center">
                <div class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $user->documents_count }}</div>
                <div class="text-[11px]">Dokumen</div>
            </div>
            <div class="w-px h-7 bg-zinc-200 dark:bg-zinc-800"></div>
            <div class="text-center">
                <div class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $user->created_at->format('d M Y') }}</div>
                <div class="text-[11px]">Bergabung</div>
            </div>
        </div>
    </div>

    <!-- Card 1: Informasi Profil -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 sm:p-8">
        <div class="pb-4 mb-5 border-b border-zinc-200 dark:border-zinc-800">
            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Informasi Profil</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Perbarui nama tampilan dan alamat email untuk masuk ke aplikasi.</p>
        </div>

        <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border {{ $errors->has('name') ? 'border-red-400 dark:border-red-500' : 'border-zinc-300 dark:border-zinc-700' }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
                @error('name')
                    <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Alamat Email *</label>
                <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border {{ $errors->has('email') ? 'border-red-400 dark:border-red-500' : 'border-zinc-300 dark:border-zinc-700' }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
                @error('email')
                    <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Role Akun</label>
                <input type="text" value="{{ ucfirst($user->role) }}" disabled
                    class="w-full max-w-xs px-3 py-2 bg-zinc-100 dark:bg-zinc-800/50 border border-zinc-200 dark:border-zinc-800 rounded-md text-sm text-zinc-500 dark:text-zinc-400 cursor-not-allowed">
            </div>

            <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end">
                <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Keamanan & Password -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 sm:p-8">
        <div class="pb-4 mb-5 border-b border-zinc-200 dark:border-zinc-800">
            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Keamanan &amp; Password</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Gunakan password minimal 8 karakter untuk menjaga keamanan akun Anda.</p>
        </div>

        <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Password Saat Ini *</label>
                <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border {{ $errors->has('current_password') ? 'border-red-400 dark:border-red-500' : 'border-zinc-300 dark:border-zinc-700' }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
                @error('current_password')
                    <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Password Baru *</label>
                    <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password"
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border {{ $errors->has('password') ? 'border-red-400 dark:border-red-500' : 'border-zinc-300 dark:border-zinc-700' }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
                    @error('password')
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password"
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
                </div>
            </div>

            <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end">
                <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-zinc-800 hover:bg-zinc-900 dark:bg-zinc-700 dark:hover:bg-zinc-600 rounded-md transition">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
