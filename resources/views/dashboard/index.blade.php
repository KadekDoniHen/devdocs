@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Dashboard Dokumentasi</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kelola Technical Specification, API Reference, dan Arsitektur Sistem.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-zinc-700 dark:text-zinc-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-md hover:bg-zinc-50 dark:hover:bg-zinc-800 transition">
                <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Proyek Baru
            </a>
            <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tulis Dokumen
            </a>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-lg border border-zinc-200 dark:border-zinc-800">
            <span class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Proyek</span>
            <div class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100 mt-1.5">{{ $stats['total_projects'] }}</div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-500 mt-0.5">Grup sistem terdaftar</div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-lg border border-zinc-200 dark:border-zinc-800">
            <span class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Total Dokumen</span>
            <div class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100 mt-1.5">{{ $stats['total_documents'] }}</div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-500 mt-0.5">TSD, API, &amp; catatan</div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-lg border border-zinc-200 dark:border-zinc-800">
            <span class="text-[11px] font-medium text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Published</span>
            <div class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100 mt-1.5">{{ $stats['published_documents'] }}</div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-500 mt-0.5">Dokumentasi aktif</div>
        </div>

        <div class="bg-white dark:bg-zinc-900 p-4 rounded-lg border border-zinc-200 dark:border-zinc-800">
            <span class="text-[11px] font-medium text-amber-700 dark:text-amber-400 uppercase tracking-wider">Draft Dokumen</span>
            <div class="text-2xl font-semibold text-zinc-900 dark:text-zinc-100 mt-1.5">{{ $stats['draft_documents'] }}</div>
            <div class="text-[11px] text-zinc-500 dark:text-zinc-500 mt-0.5">Sedang dikerjakan</div>
        </div>
    </div>

    <!-- Projects Section -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Proyek Aktif</h2>
            <a href="{{ route('projects.index') }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">Lihat semua</a>
        </div>

        @if ($projects->isEmpty())
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-8 text-center">
                <h3 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Belum ada proyek</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 mb-4">Mulai dengan membuat proyek dokumentasi pertama Anda.</p>
                <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Buat Proyek
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($projects as $project)
                    <a href="{{ route('projects.show', $project->slug) }}" class="group bg-white dark:bg-zinc-900 p-5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-8 h-8 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $project->status === 'active' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </div>

                            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">{{ $project->name }}</h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-2 leading-relaxed">
                                {{ $project->description ?? 'Tidak ada deskripsi proyek.' }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-3.5 mt-4 border-t border-zinc-200 dark:border-zinc-800 text-xs text-zinc-500 dark:text-zinc-400">
                            <div class="flex items-center gap-2">
                                <span>{{ $project->documents_count }} dokumen</span>
                                <span>&bull;</span>
                                <span>{{ $project->folders_count }} folder</span>
                            </div>
                            <span class="text-[11px]">{{ $project->updated_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Documents Table -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Dokumentasi Terakhir Diedit</h2>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
            @if ($recentDocuments->isEmpty())
                <div class="p-8 text-center text-xs text-zinc-500">
                    Belum ada dokumen yang dibuat. Klik tombol "Tulis Dokumen" di atas untuk membuat dokumen pertama.
                </div>
            @else
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach ($recentDocuments as $doc)
                        <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-md bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 dark:text-zinc-400 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('documents.show', ['project' => $doc->project->slug, 'document' => $doc->slug]) }}" class="text-sm font-medium text-zinc-900 dark:text-zinc-100 hover:text-blue-600 dark:hover:text-blue-400 transition truncate block">
                                        {{ $doc->title }}
                                    </a>
                                    <div class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">
                                        <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $doc->project->name }}</span>
                                        <span>&bull;</span>
                                        <span>Oleh {{ $doc->author->name }}</span>
                                        <span>&bull;</span>
                                        <span>Revisi #{{ $doc->version }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $doc->status === 'published' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30' : 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30' }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400 hidden sm:inline">{{ $doc->updated_at->diffForHumans() }}</span>
                                @if ($doc->project->canEdit(Auth::user()))
                                    <a href="{{ route('documents.edit', ['project' => $doc->project->slug, 'document' => $doc->slug]) }}" class="px-2.5 py-1 text-xs font-medium text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-md border border-zinc-200 dark:border-zinc-700 transition">
                                        Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Team Activity Feed -->
    @if (isset($recentActivities) && $recentActivities->isNotEmpty())
        <div class="mt-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Aktivitas Tim Terbaru</h2>
            </div>

            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg divide-y divide-zinc-200 dark:divide-zinc-800 overflow-hidden">
                @foreach ($recentActivities as $activity)
                    <div class="px-4 py-3 flex items-center justify-between gap-4 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 font-semibold text-[10px] flex items-center justify-center shrink-0">
                                {{ $activity->user ? strtoupper(substr($activity->user->name, 0, 2)) : 'SY' }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-zinc-800 dark:text-zinc-200 truncate">{{ $activity->description }}</p>
                                @if ($activity->project)
                                    <a href="{{ route('projects.show', $activity->project->slug) }}" class="text-[11px] font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                        {{ $activity->project->name }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        <span class="text-[11px] text-zinc-500 dark:text-zinc-400 shrink-0">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
