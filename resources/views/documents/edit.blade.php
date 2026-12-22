@extends('layouts.app')

@push('scripts')
    @vite(['resources/js/editor.js'])
@endpush

@section('content')
<div class="flex-1 flex flex-col h-full min-h-0 overflow-hidden bg-zinc-100 dark:bg-zinc-950">

    <form id="document-form" action="{{ route('documents.update', ['project' => $project->slug, 'document' => $document->slug]) }}" method="POST" class="flex-1 flex flex-col h-full min-h-0 overflow-hidden">
        @csrf
        @method('PUT')

        <!-- Hidden Inputs for Autosave, Uploads & Version Control -->
        <input type="hidden" id="autosave-url" value="{{ route('documents.autosave', ['project' => $project->slug, 'document' => $document->slug]) }}">
        <input type="hidden" id="attachment-upload-url" value="{{ route('documents.attachments.store', ['project' => $project->slug, 'document' => $document->slug]) }}">
        <input type="hidden" name="version" id="document-version" value="{{ $document->version }}">
        <input type="file" id="image-file-input" accept="image/png,image/jpeg,image/gif,image/webp" multiple class="hidden">

        <!-- Top Editor Navigation Bar -->
        <div class="bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 px-4 py-2 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <a href="{{ route('documents.show', ['project' => $project->slug, 'document' => $document->slug]) }}" class="text-xs font-medium text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 p-1.5 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-800 transition inline-flex items-center gap-1" title="Batal & Kembali">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Keluar</span>
                </a>

                <div class="min-w-0 flex-1 max-w-xl">
                    <input type="text" name="title" id="document-title" required value="{{ old('title', $document->title) }}" placeholder="Judul Dokumen..."
                        class="w-full text-sm font-semibold text-zinc-900 dark:text-zinc-100 bg-transparent border-0 focus:ring-0 p-0 outline-none placeholder:text-zinc-400 dark:placeholder:text-zinc-500">
                </div>

                <!-- Autosave Badge Indicator -->
                <div id="autosave-status" class="text-xs flex items-center gap-1.5 text-zinc-600 dark:text-zinc-400 bg-zinc-100 dark:bg-zinc-800 px-2.5 py-1 rounded-md border border-zinc-200 dark:border-zinc-700 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span> Siap
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <select name="folder_id" class="text-xs px-2.5 py-1.5 bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-700 rounded-md outline-none text-zinc-700 dark:text-zinc-200">
                    <option value="">(Root Dokumen)</option>
                    @foreach ($folders as $f)
                        <option value="{{ $f->id }}" {{ $document->folder_id === $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>

                <select name="status" class="text-xs px-2.5 py-1.5 bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-700 rounded-md outline-none font-medium {{ $document->status === 'published' ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                    <option value="draft" {{ $document->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $document->status === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ $document->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>

                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Revisi
                </button>
            </div>
        </div>

        <!-- Formatting Toolbar -->
        <div class="bg-zinc-50 dark:bg-zinc-900/70 border-b border-zinc-200 dark:border-zinc-800 px-4 py-1.5 flex items-center justify-between gap-2 overflow-x-auto shrink-0 text-xs text-zinc-700 dark:text-zinc-300">
            <div class="flex items-center gap-1">
                <button type="button" id="btn-undo" class="px-2 py-1 flex items-center gap-1 font-medium hover:bg-white dark:hover:bg-zinc-800 rounded transition opacity-50" title="Undo (Ctrl + Z)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a5 5 0 015 5v2m-15-7l4-4m-4 4l4 4"></path></svg>
                    Undo
                </button>
                <button type="button" id="btn-redo" class="px-2 py-1 flex items-center gap-1 font-medium hover:bg-white dark:hover:bg-zinc-800 rounded transition opacity-50" title="Redo (Ctrl + Y)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a5 5 0 00-5 5v2m15-7l-4-4m4 4l-4 4"></path></svg>
                    Redo
                </button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-bold" class="px-2 py-1 font-bold hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Bold">B</button>
                <button type="button" id="btn-italic" class="px-2 py-1 italic hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Italic">I</button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-h2" class="px-2 py-1 font-semibold hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Heading 2">H2</button>
                <button type="button" id="btn-h3" class="px-2 py-1 font-medium hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Heading 3">H3</button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-quote" class="px-2 py-1 hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Blockquote">Kutipan</button>
                <button type="button" id="btn-code" class="px-2 py-1 font-mono hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Inline Code">&lt;/&gt;</button>
                <button type="button" id="btn-codeblock" class="px-2 py-1 font-mono hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Code Block">{ }</button>
                <button type="button" id="btn-table" class="px-2 py-1 hover:bg-white dark:hover:bg-zinc-800 rounded transition" title="Tabel">Tabel</button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-upload-image" class="px-2.5 py-1 inline-flex items-center gap-1.5 font-medium text-zinc-700 dark:text-zinc-200 bg-white dark:bg-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-700 border border-zinc-200 dark:border-zinc-700 rounded-md transition" title="Unggah gambar (PNG, JPG, GIF, WebP maks 2 MB) atau paste Ctrl+V">
                    <svg class="w-3.5 h-3.5 text-zinc-500 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Gambar</span>
                </button>
                <button type="button" id="btn-toggle-attachments" class="px-2 py-1 inline-flex items-center gap-1 font-medium text-zinc-600 dark:text-zinc-300 hover:bg-white dark:hover:bg-zinc-800 rounded-md transition" title="Daftar lampiran gambar dokumen">
                    <span>Lampiran</span>
                    <span id="attachments-count" class="px-1.5 py-0.5 text-[10px] rounded bg-zinc-200 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-200 font-mono">{{ $document->attachments->count() }}</span>
                </button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-mermaid-seq" class="px-2 py-1 text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-800 border border-transparent hover:border-zinc-200 dark:hover:border-zinc-700 rounded-md font-medium transition" title="Sisipkan Sequence Diagram">
                    Sequence
                </button>
                <button type="button" id="btn-mermaid-flow" class="px-2 py-1 text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-800 border border-transparent hover:border-zinc-200 dark:hover:border-zinc-700 rounded-md font-medium transition" title="Sisipkan Flowchart">
                    Flowchart
                </button>
                <span class="text-zinc-300 dark:text-zinc-700 mx-0.5">|</span>
                <button type="button" id="btn-ai-modal" class="px-2.5 py-1 text-xs font-medium text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 rounded-md transition inline-flex items-center gap-1.5 border border-blue-200 dark:border-blue-500/30" title="AI Assistant (Google Gemini)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>AI Assistant</span>
                </button>
            </div>

            <div class="text-[11px] text-zinc-500 dark:text-zinc-400 font-mono hidden lg:flex items-center gap-2 shrink-0">
                <span>Ctrl+V gambar</span>
                <span>&bull;</span>
                <span>Ctrl+S simpan</span>
            </div>
        </div>

        <!-- Collapsible Attachments Panel -->
        <div id="attachments-panel" class="hidden bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800 px-4 py-3 shrink-0 max-h-48 overflow-y-auto dd-scroller">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Lampiran Gambar (Paste Ctrl+V, Drag &amp; Drop, atau klik Gambar)</span>
                <span class="text-[11px] text-zinc-500 dark:text-zinc-400">PNG, JPG, GIF, WebP &bull; Maks 2 MB</span>
            </div>

            <div id="attachments-empty" class="{{ $document->attachments->isNotEmpty() ? 'hidden' : '' }} text-xs text-zinc-500 dark:text-zinc-400 py-2">
                Belum ada gambar terlampir pada dokumen ini.
            </div>

            <div id="attachments-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                @foreach ($document->attachments as $attachment)
                    @php
                        $altBase = pathinfo($attachment->original_name, PATHINFO_FILENAME);
                        $altText = trim((string) preg_replace('/[\[\]()\r\n]+/', ' ', $altBase)) ?: 'gambar';
                        $attUrl = $attachment->url();
                    @endphp
                    <div class="attachment-item flex items-center gap-3 p-2 rounded-md border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900" data-attachment-id="{{ $attachment->id }}">
                        <img src="{{ $attUrl }}" alt="{{ $attachment->original_name }}" class="w-11 h-11 rounded object-cover border border-zinc-200 dark:border-zinc-800 shrink-0 bg-zinc-100 dark:bg-zinc-800">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ $attachment->original_name }}</p>
                            <p class="text-[11px] text-zinc-500 dark:text-zinc-400">{{ number_format($attachment->size_bytes / 1024, 1) }} KB</p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" class="btn-insert-attachment px-2 py-1 text-[11px] font-medium rounded border border-zinc-200 dark:border-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800" data-markdown="![{{ $altText }}]({{ $attUrl }})">
                                Sisipkan
                            </button>
                            <button type="button" class="btn-delete-attachment px-2 py-1 text-[11px] font-medium rounded border border-red-200 dark:border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10" data-delete-url="{{ route('documents.attachments.destroy', ['project' => $project->slug, 'document' => $document->slug, 'attachment' => $attachment->id], false) }}">
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Split Pane: Left Editor, Right Live Preview -->
        <div id="split-container" class="flex-1 flex overflow-hidden relative w-full min-h-0">
            <!-- Left Pane: Editor -->
            <div id="editor-pane" class="relative w-full md:w-1/2 flex flex-col bg-white dark:bg-zinc-950 overflow-hidden shrink-0 h-full min-h-0" style="min-width: 260px;">
                <textarea name="content_markdown" id="markdown-editor" spellcheck="false"
                    class="w-full flex-1 p-5 font-mono text-sm leading-relaxed text-zinc-800 dark:text-zinc-200 resize-none border-0 focus:ring-0 outline-none bg-transparent overflow-y-auto overscroll-contain h-full placeholder:text-zinc-400 dark:placeholder:text-zinc-600"
                    placeholder="Tuliskan dokumentasi Markdown, tempel gambar (Ctrl+V), atau diagram Mermaid di sini...">{{ old('content_markdown', $document->content_markdown) }}</textarea>

                <div id="editor-drop-overlay" class="hidden pointer-events-none absolute inset-3 rounded-lg border-2 border-dashed border-blue-500 bg-blue-50/90 dark:bg-zinc-900/90 flex items-center justify-center z-20">
                    <div class="text-center">
                        <p class="text-sm font-medium text-blue-700 dark:text-blue-300">Lepas gambar untuk mengunggah</p>
                        <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">PNG, JPG, GIF, atau WebP (maks 2 MB)</p>
                    </div>
                </div>
            </div>

            <!-- Draggable Resizer Gutter -->
            <div id="split-resizer" role="separator" aria-orientation="vertical" tabindex="0"
                aria-label="Pengatur lebar panel editor dan preview"
                class="hidden md:flex w-2 bg-zinc-100 dark:bg-zinc-900 hover:bg-blue-100 dark:hover:bg-blue-500/20 cursor-col-resize items-center justify-center shrink-0 border-x border-zinc-200 dark:border-zinc-800 transition-colors select-none group z-10"
                title="Geser untuk menyesuaikan lebar panel (Klik 2x untuk reset 50:50)">
                <div class="w-0.5 h-8 rounded-full bg-zinc-300 dark:bg-zinc-700 group-hover:bg-blue-500 transition-colors pointer-events-none"></div>
            </div>

            <!-- Right Pane: Live Preview -->
            <div id="preview-pane" class="flex-1 bg-white dark:bg-zinc-950 p-6 overflow-y-auto overscroll-contain hidden md:block min-w-0 h-full" style="min-width: 260px;">
                <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 mb-3 pb-1 border-b border-zinc-200 dark:border-zinc-800 shrink-0">
                    <span>Live Preview</span>
                    <button type="button" id="btn-reset-split" class="hidden text-[10px] font-medium lowercase text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1" title="Kembalikan ukuran 50:50">
                        <span>reset 50:50</span>
                    </button>
                </div>
                <div id="editor-preview" class="markdown-body"></div>
            </div>
        </div>

    </form>

    <!-- Modal AI Assistant -->
    <div id="modal-ai-assistant" class="hidden fixed inset-0 z-50 bg-zinc-950/60 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-zinc-900 rounded-lg max-w-3xl w-full p-6 shadow-xl border border-zinc-200 dark:border-zinc-800 flex flex-col max-h-[90vh] overflow-hidden">

            <div class="flex items-center justify-between pb-4 border-b border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-md bg-blue-600 flex items-center justify-center text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">DevDocs AI Assistant</h3>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Didukung oleh Google Gemini</p>
                    </div>
                </div>
                <button type="button" id="btn-close-ai-modal" class="text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 text-base px-2 py-1 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-800" aria-label="Tutup">&times;</button>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-4 pb-2 border-b border-zinc-200 dark:border-zinc-800 text-xs">
                <div class="flex items-center gap-1.5 font-medium">
                    <button type="button" id="tab-ai-refine" class="px-3 py-1.5 rounded-md bg-blue-50 dark:bg-blue-500/15 text-blue-700 dark:text-blue-300 transition">
                        Rapikan Dokumen Ini
                    </button>
                    <button type="button" id="tab-ai-generate" class="px-3 py-1.5 rounded-md text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition">
                        Generate TSD Baru
                    </button>
                </div>

                <div class="flex items-center gap-1.5 bg-zinc-50 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 px-2.5 py-1 rounded-md">
                    <span class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">Model:</span>
                    <select id="ai-model-select" class="bg-transparent text-xs text-zinc-900 dark:text-zinc-100 font-medium focus:outline-none cursor-pointer">
                        <option value="gemini-3.5-flash">Gemini 3.5 Flash</option>
                        <option value="gemini-3.7-flash">Gemini 3.7 Flash</option>
                        <option value="gemini-3.6-flash">Gemini 3.6 Flash</option>
                        <option value="gemini-3.1-flash-lite">Gemini 3.1 Flash-Lite</option>
                        <option value="gemini-3.1-pro-preview">Gemini 3.1 Pro Preview</option>
                    </select>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto py-4 space-y-4 text-xs dd-scroller">
                <div id="ai-apikey-warning" class="hidden p-3 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/30 rounded-md text-amber-800 dark:text-amber-300">
                    <strong>API Key belum terpasang:</strong> Tambahkan <code>GEMINI_API_KEY</code> pada environment variable untuk mengaktifkan AI.
                </div>

                <div id="ai-refine-panel">
                    <label class="block font-medium text-zinc-700 dark:text-zinc-300 mb-1">Instruksi Khusus (Opsional):</label>
                    <input type="text" id="ai-refine-instructions" placeholder="Misal: 'Buatkan sequence diagram alurnya' atau 'Format jadi tabel parameter'..."
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-xs text-zinc-900 dark:text-zinc-100 outline-none placeholder:text-zinc-400">
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-1">Gemini akan merapikan struktur heading, bahasa, dan menambahkan diagram Mermaid jika relevan.</p>
                </div>

                <div id="ai-generate-panel" class="hidden">
                    <label class="block font-medium text-zinc-700 dark:text-zinc-300 mb-1">Catatan / Deskripsi Fitur:</label>
                    <textarea id="ai-generate-prompt" rows="3" placeholder="Contoh: Buatkan TSD untuk integrasi QRIS Static Payment dengan webhook callback dan validasi signature HMAC-SHA256..."
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-xs text-zinc-900 dark:text-zinc-100 outline-none placeholder:text-zinc-400"></textarea>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <button type="button" id="btn-trigger-ai" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                        <span>Mulai Proses dengan Gemini</span>
                    </button>
                    <span id="ai-loading-indicator" class="hidden text-blue-600 dark:text-blue-400 font-medium flex items-center gap-1.5">
                        <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Gemini sedang memproses...
                    </span>
                </div>

                <div id="ai-output-container" class="hidden pt-3 border-t border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="font-semibold text-zinc-800 dark:text-zinc-200">Hasil dari Gemini:</span>
                        <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-medium">Selesai diproses</span>
                    </div>
                    <textarea id="ai-result-text" rows="10"
                        class="w-full p-3 bg-zinc-950 text-zinc-100 font-mono text-xs rounded-md border border-zinc-800 outline-none leading-relaxed"></textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-ai" class="px-3.5 py-1.5 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 rounded-md">
                    Tutup
                </button>
                <button type="button" id="btn-apply-ai" disabled class="px-4 py-1.5 text-xs font-medium text-white bg-emerald-600 hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed rounded-md transition">
                    Terapkan ke Editor
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
