@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 w-full">

    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('documents.show', ['project' => $project->slug, 'document' => $document->slug]) }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1.5 mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dokumen
            </a>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Riwayat Revisi Dokumen</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Daftar snapshot versi untuk: <strong class="text-zinc-700 dark:text-zinc-200 font-medium">{{ $document->title }}</strong></p>
        </div>
        <div class="text-xs text-zinc-500 dark:text-zinc-400 shrink-0">
            Versi Aktif: <strong class="text-blue-600 dark:text-blue-400 font-mono text-sm">v{{ $document->version }}</strong>
        </div>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
        @if ($revisions->isEmpty())
            <div class="p-8 text-center text-xs text-zinc-500">
                Belum ada riwayat snapshot revisi tersimpan.
            </div>
        @else
            <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($revisions as $rev)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                        <div>
                            <div class="flex items-center gap-2.5 mb-1.5">
                                <span class="px-2 py-0.5 text-[11px] font-mono font-medium rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">
                                    Revisi #{{ $rev->revision_number }}
                                </span>
                                <h3 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $rev->title }}</h3>
                            </div>
                            <p class="text-xs text-zinc-600 dark:text-zinc-300 mb-1.5">{{ $rev->change_summary ?? 'Penyimpanan berkala' }}</p>
                            <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                                <span>Editor: {{ $rev->editor?->name ?? 'Sistem' }}</span>
                                <span>&bull;</span>
                                <span>{{ $rev->created_at->format('d M Y, H:i:s') }} ({{ $rev->created_at->diffForHumans() }})</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if ($rev->revision_number !== $document->version)
                                <form action="{{ route('documents.restore', ['project' => $project->slug, 'document' => $document->slug, 'revision' => $rev->id]) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memulihkan dokumen ke versi Revisi #{{ $rev->revision_number }}? Snapshot saat ini akan disimpan sebagai revisi baru.')">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/10 hover:bg-amber-100 dark:hover:bg-amber-500/20 border border-amber-200 dark:border-amber-500/30 rounded-md transition">
                                        Pulihkan Versi Ini
                                    </button>
                                </form>
                            @else
                                <span class="px-2.5 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-500/10 rounded-md border border-emerald-200 dark:border-emerald-500/30">
                                    Sedang Aktif
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
