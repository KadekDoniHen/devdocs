@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8 w-full">

    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1.5 mb-2">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Proyek
        </a>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Buat Proyek Baru</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Proyek berfungsi sebagai wadah modul dokumentasi sistem Anda.</p>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 sm:p-8">
        <form action="{{ route('projects.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Nama Proyek *</label>
                <input type="text" name="name" id="name" required placeholder="Contoh: Payment Center, Kawitan Core, Auth Service" value="{{ old('name') }}"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition placeholder:text-zinc-400">
                <p class="text-[11px] text-zinc-500 mt-1">Slug URL akan dibuat otomatis berdasarkan nama proyek.</p>
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="3" placeholder="Tuliskan tujuan, lingkup arsitektur, atau fungsionalitas utama proyek ini..."
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition placeholder:text-zinc-400">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2.5">
                <a href="{{ route('projects.index') }}" class="px-3.5 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
