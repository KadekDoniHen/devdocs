@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

    <div class="flex items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Daftar Proyek</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kelompokkan dokumentasi berdasarkan sistem atau repository software.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Proyek Baru
        </a>
    </div>

    @if ($projects->isEmpty())
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-12 text-center">
            <h3 class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Belum ada proyek</h3>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 mb-4">Mulai dengan membuat proyek dokumentasi pertama Anda.</p>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                Buat Proyek Baru
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($projects as $project)
                <div class="bg-white dark:bg-zinc-900 p-5 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $project->status === 'active' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                                @php $roleLabel = $project->roleFor(Auth::user()); @endphp
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700 capitalize">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                            @if ($project->canManage(Auth::user()))
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('projects.edit', $project->slug) }}" class="p-1.5 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-800 rounded-md transition" title="Edit Proyek">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <button type="button"
                                        onclick="openDeleteProjectModal('{{ $project->slug }}', '{{ addslashes($project->name) }}')"
                                        class="p-1.5 text-zinc-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-md transition"
                                        title="Hapus Proyek">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('projects.show', $project->slug) }}" class="block group">
                            <h2 class="text-base font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">{{ $project->name }}</h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 line-clamp-3 leading-relaxed">
                                {{ $project->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </a>
                    </div>

                    <div class="pt-4 mt-4 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                        <div class="flex items-center gap-2">
                            <span class="text-zinc-700 dark:text-zinc-300 font-medium">{{ $project->documents_count }} dokumen</span>
                            <span>&bull;</span>
                            <span>{{ $project->folders_count }} folder</span>
                        </div>
                        <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">
                            Buka
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @endif

</div>
@endsection
