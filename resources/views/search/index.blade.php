@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 w-full">

    <div class="mb-8">
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100 mb-4">Pencarian Global</h1>

        <form action="{{ route('search') }}" method="GET" class="relative">
            <input type="text" name="q" value="{{ $query }}" placeholder="Cari nama proyek, judul dokumen, atau kata kunci..." autofocus
                class="w-full pl-10 pr-20 py-2.5 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition placeholder:text-zinc-400">
            <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <button type="submit" class="absolute right-2 top-1.5 px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                Cari
            </button>
        </form>
    </div>

    @if ($query !== '')
        <div class="mb-4 text-xs text-zinc-500 dark:text-zinc-400">
            Hasil pencarian untuk "<strong class="text-zinc-900 dark:text-zinc-200">{{ $query }}</strong>":
        </div>

        @if ($projects->isNotEmpty())
            <div class="mb-8">
                <h3 class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 mb-3">Proyek Terkait</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($projects as $p)
                        <a href="{{ route('projects.show', $p->slug) }}" class="p-4 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg hover:border-zinc-400 dark:hover:border-zinc-600 transition block">
                            <h4 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 hover:text-blue-600 dark:hover:text-blue-400">{{ $p->name }}</h4>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-1">{{ $p->description }}</p>
                            <span class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-2 inline-block">{{ $p->documents_count }} dokumen</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <h3 class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 mb-3">Dokumen Terkait</h3>

            @if ($documents->isEmpty())
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-8 text-center text-xs text-zinc-500">
                    Tidak ditemukan dokumen yang cocok dengan kata kunci tersebut.
                </div>
            @else
                <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg divide-y divide-zinc-200 dark:divide-zinc-800 overflow-hidden">
                    @foreach ($documents as $doc)
                        <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ $doc->project->name }}</span>
                                @if ($doc->folder)
                                    <span class="text-xs text-zinc-500">/ {{ $doc->folder->name }}</span>
                                @endif
                                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $doc->status === 'published' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300' }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </div>

                            <a href="{{ route('documents.show', ['project' => $doc->project->slug, 'document' => $doc->slug]) }}" class="text-sm font-semibold text-zinc-900 dark:text-zinc-100 hover:text-blue-600 dark:hover:text-blue-400 transition">
                                {{ $doc->title }}
                            </a>

                            @if ($doc->summary)
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 line-clamp-2">{{ $doc->summary }}</p>
                            @endif

                            <div class="flex items-center gap-2 text-[11px] text-zinc-500 dark:text-zinc-400 mt-2">
                                <span>Penulis: {{ $doc->author->name }}</span>
                                <span>&bull;</span>
                                <span>Revisi #{{ $doc->version }}</span>
                                <span>&bull;</span>
                                <span>Diperbarui {{ $doc->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-12 text-center text-xs text-zinc-500">
            Ketik kata kunci untuk mulai mencari dokumen teknis, API endpoint, atau proyek.
        </div>
    @endif

</div>
@endsection
