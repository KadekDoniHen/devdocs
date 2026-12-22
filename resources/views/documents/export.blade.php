<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ $document->title }} — DevDocs Export</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/reader.js'])

    <style>
        @page {
            size: auto;
            margin: 0;
        }

        @media print {
            .no-print,
            .code-copy-btn,
            button.code-copy-btn,
            #export-loading-overlay {
                display: none !important;
                visibility: hidden !important;
            }

            body {
                background: #ffffff !important;
                color: #09090b !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .export-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 16mm 18mm !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }

            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body class="bg-zinc-100 text-zinc-900 font-sans antialiased p-4 md:p-8">

    <!-- Top Action Bar (Hidden on print) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-lg border border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <h3 class="text-sm font-semibold text-zinc-900">Mode Ekspor Dokumen</h3>

                <span id="export-status-badge" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <svg class="w-3 h-3 animate-spin text-amber-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses dokumen...</span>
                </span>
            </div>
            <p id="export-status-desc" class="text-xs text-zinc-500">Sedang merender Markdown, gambar, diagram, dan pewarnaan kode.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="window.close()" class="px-3 py-2 text-xs font-medium text-zinc-700 hover:text-zinc-900 bg-white hover:bg-zinc-50 border border-zinc-200 rounded-md transition">
                Tutup
            </button>
            <button type="button" id="btn-download-html" onclick="downloadStandaloneHtml()" disabled
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-zinc-800 bg-white hover:bg-zinc-50 border border-zinc-300 disabled:opacity-50 disabled:cursor-not-allowed rounded-md transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Unduh HTML</span>
            </button>
            <button type="button" id="btn-print-pdf" onclick="triggerPrint()" disabled
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-md transition">
                <svg id="btn-print-icon" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                <span id="btn-print-text">Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Exportable Document Container -->
    <div class="export-container relative max-w-4xl mx-auto bg-white p-8 md:p-12 rounded-lg border border-zinc-200">

        <!-- Loading Overlay -->
        <div id="export-loading-overlay" class="no-print absolute inset-0 z-20 bg-white/95 rounded-lg flex flex-col items-center justify-center p-8 transition-opacity duration-200">
            <div class="w-10 h-10 rounded-md bg-zinc-100 border border-zinc-200 flex items-center justify-center mb-3 text-zinc-700">
                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
            <h4 class="text-sm font-semibold text-zinc-900 mb-1">Menyiapkan Dokumen</h4>
            <p class="text-xs text-zinc-500 max-w-md text-center leading-relaxed">
                Memproses teks, gambar lampiran, pewarnaan sintaks, dan diagram sistem.
            </p>
        </div>

        <!-- Header -->
        <div class="border-b border-zinc-200 pb-6 mb-8">
            <div class="text-xs uppercase tracking-wider font-semibold text-blue-600 mb-1">
                {{ $project->name }} &bull; Technical Specification
            </div>
            <h1 class="text-3xl font-bold text-zinc-900 tracking-tight mb-2">{{ $document->title }}</h1>

            <div class="flex flex-wrap items-center gap-3 text-xs text-zinc-500 mt-3">
                <span>Versi: <strong class="text-zinc-800">#{{ $document->version }}</strong></span>
                <span>&bull;</span>
                <span>Penulis: <strong class="text-zinc-800">{{ $document->author->name }}</strong></span>
                <span>&bull;</span>
                <span>Status: <strong class="text-zinc-800">{{ ucfirst($document->status) }}</strong></span>
                <span>&bull;</span>
                <span>Tanggal: <strong class="text-zinc-800">{{ $document->updated_at->format('d F Y') }}</strong></span>
            </div>

            @if ($document->summary)
                <div class="mt-4 p-3 bg-zinc-50 border-l-4 border-blue-600 text-xs text-zinc-700">
                    {{ $document->summary }}
                </div>
            @endif
        </div>

        <!-- Raw Markdown for reader.js -->
        <textarea id="raw-markdown" class="hidden">{{ $document->content_markdown }}</textarea>

        <!-- Render Target -->
        <article id="doc-render-target" class="markdown-body">
            <p class="text-xs text-zinc-400">Merender dokumen...</p>
        </article>

        <!-- API Endpoints -->
        @if ($document->apiEndpoints->isNotEmpty())
            <div id="export-api-section" class="mt-12 pt-8 border-t border-zinc-200">
                <h2 class="text-lg font-semibold text-zinc-900 mb-4">Spesifikasi Endpoint API</h2>
                @foreach ($document->apiEndpoints as $api)
                    <div class="api-endpoint-card border border-zinc-200 rounded-lg p-4 mb-4 text-xs">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2 py-0.5 rounded font-semibold uppercase bg-zinc-900 text-white">{{ $api->method }}</span>
                            <code class="font-mono font-medium">{{ $api->path }}</code>
                        </div>
                        <p class="text-zinc-600 mb-1">{{ $api->description }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="no-print mt-12 pt-6 border-t border-zinc-200 text-center text-xs text-zinc-400">
            Diekspor dari DevDocs pada {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    <script>
        const ATTACHMENT_DATA_URIS = @json($attachmentDataUris ?? [], JSON_UNESCAPED_SLASHES);
        const EXPORT_DOC_TITLE = @json($document->title);
        const EXPORT_DOC_SLUG = @json($document->slug);
        const EXPORT_PROJECT_NAME = @json($project->name);
        const EXPORT_META_LINE = @json('Versi #' . $document->version . ' • ' . $document->author->name . ' • ' . $document->updated_at->format('d F Y'));

        function onDocumentReady() {
            const overlay = document.getElementById('export-loading-overlay');
            if (overlay) {
                overlay.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => overlay.remove(), 250);
            }

            const badge = document.getElementById('export-status-badge');
            if (badge) {
                badge.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200';
                badge.innerHTML = `
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Dokumen Siap Diekspor</span>
                `;
            }

            const desc = document.getElementById('export-status-desc');
            if (desc) {
                desc.textContent = 'Semua diagram, gambar, tautan, dan baris kode selesai dirender.';
            }

            const printBtn = document.getElementById('btn-print-pdf');
            if (printBtn) {
                printBtn.removeAttribute('disabled');
            }

            const htmlBtn = document.getElementById('btn-download-html');
            if (htmlBtn) {
                htmlBtn.removeAttribute('disabled');
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function downloadStandaloneHtml() {
            const sourceArticle = document.getElementById('doc-render-target');
            if (!sourceArticle) {
                return;
            }

            const clone = sourceArticle.cloneNode(true);
            clone.querySelectorAll('.code-copy-btn').forEach((btn) => btn.remove());

            clone.querySelectorAll('img').forEach((img) => {
                const rawSrc = img.getAttribute('src') || '';
                if (ATTACHMENT_DATA_URIS[rawSrc]) {
                    img.setAttribute('src', ATTACHMENT_DATA_URIS[rawSrc]);
                } else {
                    try {
                        const pathname = new URL(rawSrc, window.location.origin).pathname;
                        if (ATTACHMENT_DATA_URIS[pathname]) {
                            img.setAttribute('src', ATTACHMENT_DATA_URIS[pathname]);
                        }
                    } catch (_) {}
                }
            });

            const apiSection = document.getElementById('export-api-section');
            const apiHtml = apiSection ? apiSection.outerHTML : '';

            const standaloneHtml = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>${escapeHtml(EXPORT_DOC_TITLE)} — ${escapeHtml(EXPORT_PROJECT_NAME)}</title>
<style>
  body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; color: #18181b; background: #ffffff; margin: 0; padding: 32px 20px; line-height: 1.7; }
  .wrap { max-width: 820px; margin: 0 auto; }
  .doc-header { border-bottom: 1px solid #e4e4e7; padding-bottom: 16px; margin-bottom: 24px; }
  .eyebrow { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #2563eb; margin-bottom: 4px; }
  h1 { font-size: 28px; margin: 0 0 8px; line-height: 1.25; }
  h2 { font-size: 22px; margin-top: 28px; padding-bottom: 6px; border-bottom: 1px solid #f4f4f5; }
  h3 { font-size: 18px; margin-top: 20px; }
  .meta { font-size: 12px; color: #71717a; }
  a { color: #2563eb; text-decoration: underline; overflow-wrap: anywhere; }
  img { max-width: 100%; height: auto; border-radius: 6px; border: 1px solid #e4e4e7; display: block; margin: 16px 0; }
  pre { background: #0d1117; color: #e6edf3; padding: 14px 16px; border-radius: 6px; overflow-x: auto; font-size: 13px; line-height: 1.5; }
  pre a { color: #60a5fa; }
  code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.9em; }
  p code, li code, td code { background: #f4f4f5; color: #be123c; padding: 2px 5px; border-radius: 4px; }
  table { width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 14px; }
  th, td { border: 1px solid #e4e4e7; padding: 8px 10px; text-align: left; }
  th { background: #f4f4f5; font-weight: 600; }
  blockquote { border-left: 4px solid #3b82f6; background: #fafafa; margin: 16px 0; padding: 10px 14px; color: #52525b; }
  .mermaid-container { border: 1px solid #e4e4e7; border-radius: 8px; padding: 16px; margin: 20px 0; text-align: center; overflow-x: auto; }
  .api-endpoint-card { border: 1px solid #e4e4e7; border-radius: 8px; padding: 12px 14px; margin-bottom: 12px; }
</style>
</head>
<body>
  <div class="wrap">
    <div class="doc-header">
      <div class="eyebrow">${escapeHtml(EXPORT_PROJECT_NAME)} &bull; Technical Specification</div>
      <h1>${escapeHtml(EXPORT_DOC_TITLE)}</h1>
      <div class="meta">${escapeHtml(EXPORT_META_LINE)}</div>
    </div>
    <article class="markdown-body">${clone.innerHTML}</article>
    ${apiHtml}
  </div>
</body>
</html>`;

            const blob = new Blob([standaloneHtml], { type: 'text/html;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const anchor = document.createElement('a');
            anchor.href = url;
            anchor.download = `${EXPORT_DOC_SLUG || 'dokumen'}.html`;
            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();
            URL.revokeObjectURL(url);
        }

        function triggerPrint() {
            const btn = document.getElementById('btn-print-pdf');
            const text = document.getElementById('btn-print-text');
            const icon = document.getElementById('btn-print-icon');

            if (btn && text) {
                btn.setAttribute('disabled', 'disabled');
                text.textContent = 'Membuka dialog cetak...';
                if (icon) {
                    icon.classList.add('animate-spin');
                }
            }

            setTimeout(() => {
                window.print();
                setTimeout(() => {
                    if (btn && text) {
                        btn.removeAttribute('disabled');
                        text.textContent = 'Cetak / Simpan PDF';
                        if (icon) {
                            icon.classList.remove('animate-spin');
                        }
                    }
                }, 1000);
            }, 100);
        }

        window.addEventListener('devdocs:ready', () => {
            onDocumentReady();
        });

        if (window.__devdocs_rendered) {
            onDocumentReady();
        }

        setTimeout(() => {
            onDocumentReady();
        }, 4500);
    </script>

</body>
</html>
