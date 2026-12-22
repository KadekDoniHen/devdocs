@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 w-full">

    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition inline-flex items-center gap-1.5 mb-2">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>
        <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Tulis Dokumen Baru</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Buat Technical Specification Document (TSD), API Reference, atau panduan teknis.</p>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg p-6 sm:p-8">
        <form action="{{ route('documents.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="project_id" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Pilih Proyek *</label>
                    <select name="project_id" id="project_id" required class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 dark:focus:border-blue-500 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                        @foreach ($projects as $p)
                            <option value="{{ $p->id }}" {{ (old('project_id', $selectedProject->id ?? null) == $p->id) ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="folder_id" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Pilih Folder (Opsional)</label>
                    <select name="folder_id" id="folder_id" class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 dark:focus:border-blue-500 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                        <option value="">(Root Dokumen)</option>
                        @if ($selectedProject && $selectedProject->folders)
                            @foreach ($selectedProject->folders as $f)
                                <option value="{{ $f->id }}" {{ (old('folder_id', $folderId) == $f->id) ? 'selected' : '' }}>
                                    {{ $f->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>

            <div>
                <label for="title" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Judul Dokumen *</label>
                <input type="text" name="title" id="title" required placeholder="Contoh: QRIS Payment Webhook, Access Token Authentication" value="{{ old('title') }}"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 dark:focus:border-blue-500 focus:ring-1 focus:ring-blue-600 dark:focus:ring-blue-500 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none transition placeholder:text-zinc-400 dark:placeholder:text-zinc-500">
            </div>

            <div>
                <label for="summary" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Ringkasan Singkat</label>
                <textarea name="summary" id="summary" rows="2" placeholder="Jelaskan secara singkat kegunaan atau cakupan dokumen ini..."
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 dark:focus:border-blue-500 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none placeholder:text-zinc-400 dark:placeholder:text-zinc-500">{{ old('summary') }}</textarea>
            </div>

            <div>
                <label for="content_markdown" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Isi Dokumen Awal (Markdown)</label>
                <textarea name="content_markdown" id="content_markdown" rows="8"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 dark:focus:border-blue-500 rounded-md text-sm font-mono text-zinc-900 dark:text-zinc-100 outline-none">{{ old('content_markdown', "# Overview\n\nTuliskan spesifikasi teknis di sini...\n\n```mermaid\nsequenceDiagram\n    Client->>Server: Request\n    Server-->>Client: Response\n```") }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Status Awal</label>
                <select name="status" id="status" class="w-full max-w-xs px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                    <option value="draft">Draft (Belum Dipublikasikan)</option>
                    <option value="published">Published (Dapat Dibaca)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2.5">
                <a href="{{ route('dashboard') }}" class="px-3.5 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Buat &amp; Mulai Mengedit
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const projectFoldersMap = @json($projectFoldersMap ?? []);
        const projectSelect = document.getElementById('project_id');
        const folderSelect = document.getElementById('folder_id');

        if (!projectSelect || !folderSelect) return;

        function syncFolders(selectedFolderId = null) {
            const projectId = projectSelect.value;
            const folders = projectFoldersMap[projectId] || [];

            folderSelect.innerHTML = '<option value="">(Root Dokumen)</option>';
            folders.forEach((f) => {
                const option = document.createElement('option');
                option.value = f.id;
                option.textContent = f.name;
                if (selectedFolderId !== null && String(f.id) === String(selectedFolderId)) {
                    option.selected = true;
                }
                folderSelect.appendChild(option);
            });
        }

        projectSelect.addEventListener('change', () => syncFolders(null));

        const initialFolderId = @json(old('folder_id', $folderId));
        if (projectSelect.value) {
            syncFolders(initialFolderId);
        }
    });
</script>
@endpush
@endsection
