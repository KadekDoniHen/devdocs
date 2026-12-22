@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8 w-full">

    <div class="mb-6">
        <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1.5 mb-2">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Proyek
        </a>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Pengaturan Proyek: {{ $project->name }}</h1>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 sm:p-8">
        <form action="{{ route('projects.update', $project->slug) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Nama Proyek *</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $project->name) }}"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Status Proyek</label>
                <select name="status" id="status" class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                    <option value="active" {{ $project->status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="archived" {{ $project->status === 'archived' ? 'selected' : '' }}>Diarsipkan (Archived)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2.5">
                <a href="{{ route('projects.show', $project->slug) }}" class="px-3.5 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Perbarui Proyek
                </button>
            </div>
        </form>
    </div>

    <!-- Public Sharing Settings -->
    <div class="mt-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Akses Publik (Hanya Lihat)</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                    @if ($project->isPubliclyAccessible())
                        Proyek ini dapat dilihat publik tanpa login melalui link khusus (hanya dokumen Published).
                    @else
                        Proyek ini bersifat privat. Aktifkan untuk membuat link publik read-only.
                    @endif
                </p>
            </div>
            <form action="{{ route('projects.share.toggle', $project->slug) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" class="px-3.5 py-2 text-xs font-medium rounded-md transition {{ $project->isPubliclyAccessible() ? 'bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/30 hover:bg-red-100' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                    {{ $project->isPubliclyAccessible() ? 'Nonaktifkan Publik' : 'Aktifkan Publik' }}
                </button>
            </form>
        </div>

        @if ($project->isPubliclyAccessible())
            <div class="mt-4 pt-4 border-t border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center gap-2">
                <input type="text" readonly value="{{ $project->publicShareUrl() }}"
                    class="flex-1 px-3 py-2 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-700 rounded-md text-xs font-mono text-zinc-700 dark:text-zinc-200 outline-none">
                <a href="{{ $project->publicShareUrl() }}" target="_blank"
                    class="px-3 py-2 text-xs font-medium text-center text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/30 hover:bg-blue-100 dark:hover:bg-blue-500/20 rounded-md transition shrink-0">
                    Buka Link Publik
                </a>
                <form action="{{ route('projects.share.regenerate', $project->slug) }}" method="POST" onsubmit="return confirm('Reset link publik? Link lama tidak lagi berlaku.')">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-3 py-2 text-xs font-medium text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/30 hover:bg-amber-100 rounded-md transition">
                        Reset Link
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Danger Zone -->
    <div class="mt-6 bg-white dark:bg-zinc-900 border border-red-200 dark:border-red-500/30 rounded-lg p-6">
        <h3 class="text-[11px] font-semibold uppercase tracking-wider text-red-600 dark:text-red-400 mb-1">Zona Bahaya</h3>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">Tindakan berikut bersifat destruktif dan akan menghapus proyek beserta seluruh dokumen dan foldernya.</p>

        <div class="flex items-center justify-between pt-3 border-t border-zinc-200 dark:border-zinc-800 gap-4">
            <div>
                <h4 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Hapus Proyek Ini</h4>
                <p class="text-xs text-zinc-500">Seluruh folder, dokumen, dan endpoint akan dihapus permanen.</p>
            </div>
            <form action="{{ route('projects.destroy', $project->slug) }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN? Seluruh proyek \'{{ $project->name }}\' beserta seluruh dokumen di dalamnya akan dihapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition">
                    Hapus Proyek
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
