# DevDocs — Codebase Activity Log

File ini mencatat riwayat perubahan kode, penambahan fitur, perbaikan bug, dan hasil pengujian pada project DevDocs agar setiap pembaruan terdokumentasi dan ikut tersimpan di repository Git.

---

## [2026-12-22] Document Images, Auto-Link URLs & UI Revamp

### Fitur Baru
1. **Dukungan Gambar di Dokumen (Upload, Paste `Ctrl+V`, Drag & Drop, Lightbox, Export):**
   - Menambahkan migrasi `database/migrations/2026_12_22_000001_add_token_and_content_to_attachments_table.php` untuk kolom `token` (unique) dan `content_base64` pada tabel `attachments` agar gambar aman tersimpan di PostgreSQL pada runtime PaaS ephemeral (Wasmer Edge).
   - Memperbarui model `app/Models/Attachment.php` (`generateToken()`, `url()`, `dataUri()`, `$hidden = ['content_base64']`).
   - Menambahkan `app/Http/Controllers/AttachmentController.php` dan route:
     - `GET /attachments/{token}` (`attachments.show`) dengan otorisasi publik/privat mengikuti visibilitas proyek & status dokumen (`Cache-Control` adaptif + header `X-Content-Type-Options: nosniff`).
     - `POST /projects/{project:slug}/docs/{document:slug}/attachments` (`documents.attachments.store`) dengan validasi PNG/JPG/JPEG/GIF/WebP maks 2 MB (SVG diblokir) dan pencatatan `ActivityLog`.
     - `DELETE /projects/{project:slug}/docs/{document:slug}/attachments/{attachment}` (`documents.attachments.destroy`).
   - Menambahkan tombol **Gambar**, panel collapsible **Lampiran**, paste clipboard (`Ctrl+V`), dan overlay drag & drop di `resources/views/documents/edit.blade.php` & `resources/js/editor.js`.
   - Menambahkan pratinjau zoom gambar menggunakan native `<dialog closedby="any">` (dengan fallback light-dismiss Safari) di `resources/js/markdown.js`.
   - Memperbarui `DocumentController::export()` & `resources/views/documents/export.blade.php` untuk menunggu gambar selesai dimuat (`waitForImages`) sebelum siap cetak PDF serta menambahkan tombol **Unduh HTML** standalone dengan gambar ter-embed base64.

2. **Auto-Link URL Aman (Teks & Code Block):**
   - Menambahkan modul bersama `resources/js/markdown.js` (`sanitizeMarkdownHtml`, `linkifyUrls`, `waitForImages`, `setupImageLightbox`) dan menggunakannya di `reader.js` & `editor.js`.
   - Mengubah URL `http://` dan `https://` menjadi tautan biru bergaris bawah yang dapat diklik (termasuk di dalam `<pre><code>`), memangkas karakter pembungkus seperti `*`, `_`, `~`, tanda baca akhir sambil menjaga keseimbangan tanda kurung, serta mempertahankan `target="_blank" rel="noopener noreferrer"` di `DOMPurify`.
   - Menambahkan token `--dd-link` dan aturan CSS `.markdown-body a`, `.markdown-body pre a.dd-autolink`, `.markdown-body img`, scroll containment `dialog:modal` / `dialog::backdrop`, dan aturan `@media print` di `resources/css/app.css`.

3. **Revamp UI ke Gaya Dokumentasi Developer yang Bersih:**
   - Menyelaraskan seluruh layout dan halaman Blade (`login`, `layouts/app`, `layouts/public`, `public/*`, `dashboard`, `projects/*`, `documents/*`, `account`, `users`, `search`) dengan palet netral `zinc`, border tipis 1px, sudut `rounded-lg`/`rounded-md`, dan satu aksen solid `blue-600`.
   - Menghapus panah dekoratif (`&rarr;`, `&larr;`), gradien ungu/glow, `backdrop-blur-xl`, animasi `animate-pulse` statis, emoji di tombol/tab/badge/dropdown, tanda `+` ganda pada tombol ber-ikon, serta teks hardcoded `Local Mode`.

### Pengujian Otomatis
- Menambahkan `tests/Feature/DocumentImageTest.php` (6 test case: upload/view/delete editor, penolakan SVG/non-image, pembatasan viewer/outsider, proteksi gambar privat, akses gambar publik & pencabutan saat kembali draft, serta export dengan peta inline base64).

---

## [2026-11-27] Team Collaboration, Admin User Management & Permission System

### Fitur Baru
1. **Manajemen User Khusus Admin (`/users`):**
   - Menambahkan middleware `EnsureUserIsAdmin` (`admin`) di `app/Http/Middleware/EnsureUserIsAdmin.php` dan registrasi alias di `bootstrap/app.php`.
   - Menambahkan `UserManagementController` (`app/Http/Controllers/UserManagementController.php`) dan view `resources/views/users/index.blade.php` untuk membuat user baru, mengubah role (`admin` / `member`), mereset password, dan menghapus user (dengan proteksi admin tidak bisa menghapus/menurunkan akunnya sendiri).
   - Menu **Manajemen Tim** di sidebar (`resources/views/layouts/app.blade.php`) hanya tampil untuk user dengan role `admin`.

2. **Berbagi Proyek ke Anggota Tim & Sistem Permission (`project_members`):**
   - Menambahkan tabel `project_members` melalui migrasi `database/migrations/2026_11_27_000001_create_team_collaboration_tables.php` dan model `ProjectMember`.
   - Menambahkan 3 level izin proyek:
     - `viewer` (**Lihat Saja**): membaca dokumen, riwayat revisi, ekspor, dan berkomentar.
     - `editor` (**Bisa Edit**): seluruh izin `viewer` + membuat/mengedit/memindahkan/mempublikasikan/menghapus dokumen & folder.
     - `manager` (**Kelola Proyek**): seluruh izin `editor` + mengelola anggota tim, mengatur share publik, edit pengaturan proyek, dan hapus proyek.
   - Menambahkan `ProjectMemberController` (`app/Http/Controllers/ProjectMemberController.php`) untuk menambah, mengubah permission, dan mencabut akses anggota.
   - Menambahkan isolasi & pengecekan akses menyeluruh di `Project::scopeAccessibleBy()`, `Project::roleFor()`, `canView()`, `canEdit()`, `canManage()` serta penegakan di `AppServiceProvider`, `DashboardController`, `SearchController`, `ProjectController`, dan `DocumentController`.
   - Memperbarui modal **Bagikan** di `resources/views/projects/show.blade.php` untuk mengelola anggota tim sekaligus link publik.

3. **Fitur Kolaborasi Tim (Komentar Dokumen, Aktivitas Tim, Indikator Peran):**
   - Menambahkan tabel & model `document_comments` (`DocumentComment`, `DocumentCommentController`) untuk diskusi tim langsung di halaman baca dokumen (`resources/views/documents/show.blade.php`).
   - Menambahkan tabel & model `activity_logs` (`ActivityLog`) untuk mencatat aktivitas proyek/dokumen/anggota/user secara real-time dan menampilkannya di `resources/views/dashboard/index.blade.php`.
   - Menambahkan badge peran dan avatar anggota tim pada daftar & detail proyek (`resources/views/projects/index.blade.php`, `resources/views/projects/show.blade.php`).
   - Membuat operator pencarian di `SearchController.php` adaptif (`ILIKE` untuk PostgreSQL, `LIKE` untuk SQLite/lainnya).

### Pengujian Otomatis
- Menambahkan `tests/Feature/TeamCollaborationTest.php` untuk menguji akses admin vs member pada manajemen user, penegakan izin `viewer`/`editor`/`manager`, isolasi proyek non-anggota, komentar dokumen, dan pencatatan aktivitas tim.

### Konfigurasi Production & `.gitignore`
- Memperbarui `.env.production.example` dan membuat `.env.production` lokal (ter-ignore Git) sesuai endpoint PostgreSQL Wasmer (`psql.fr-roub1.bengt.wasmernet.com:20184`, database `db_68ee9e74`, user `user_f6d5a816`, `APP_URL=https://devdocs.wasmer.app`, password dikosongkan).
- Memperbarui fallback `config/database.php` (`pgsql.database`) agar membaca `DB_DATABASE` atau `DB_NAME`.
- Memperketat `.gitignore` agar seluruh `.env` lokal, file SQLite lokal, cache/vendor/build, dan konfigurasi editor/AI lokal (`/.claude`, `/.gemini`, `/.agent`, `/.agents`, `/.mcp.json`, `/boost.json`) tidak ikut ter-push.

### Perbaikan Bug Hapus Folder & Isolasi Database Testing
- Memperbaiki bug `404 Not Found` saat menghapus folder di production (`routes/web.php`, `ProjectController::destroyFolder`, `AppServiceProvider.php`):
  - Mengaktifkan `URL::forceScheme('https')` juga ketika header proxy `X-Forwarded-Proto: https` terdeteksi.
  - Memindahkan route `DELETE /projects/{project:slug}/folders/{folder}` keluar dari `scopeBindings()` dan menangani folder yang sudah terhapus agar redirect kembali ke halaman proyek tanpa `404`.
  - Menambahkan fallback redirect `GET /projects/{project:slug}/folders/{folder}` ke halaman proyek dan memastikan dokumen di dalam folder & subfolder dipindahkan ke root (`folder_id = null`) dalam transaksi database.
- Mengamankan `DatabaseSeeder.php` agar tidak membuat ulang data/folder demo apabila database sudah memiliki user atau proyek.
- Mengonfigurasi `phpunit.xml` ke SQLite in-memory (`:memory:`) dan memperbarui `DevDocsTest.php` agar seluruh automated testing selalu berjalan terisolasi di RAM tanpa menyentuh database lokal maupun database live.

---

## [2026-11-26] Public Project Sharing, Login Security & PaaS Deployment

### Fitur & Perubahan
1. **Konfigurasi Production & PaaS (`Wasmer` / `Nixpacks`):**
   - Menambahkan `trustProxies(at: '*')` di `bootstrap/app.php` dan `URL::forceScheme('https')` untuk production di `AppServiceProvider.php`.
   - Menambahkan `.env.production.example`, `nixpacks.toml`, serta script switch `env:dev` dan `env:prod` di `composer.json`.
2. **Keamanan Halaman Login (`resources/views/auth/login.blade.php`):**
   - Menghapus pre-fill kredensial admin default dan kotak hint demo dari form login.
3. **Share Proyek ke Publik (Read-Only tanpa Login):**
   - Menambahkan migrasi `2026_11_26_000001_add_public_sharing_to_projects_table.php` (`is_public`, `share_token`).
   - Menambahkan `PublicProjectController`, route `/share/{token}` & `/share/{token}/docs/{documentSlug}`, serta layout publik (`resources/views/layouts/public.blade.php`, `resources/views/public/project.blade.php`, `resources/views/public/document.blade.php`).
   - Menambahkan `tests/Feature/PublicProjectShareTest.php`.
4. **Perbaikan Bug Tampilan Share:**
   - Memperbaiki area putih di bagian bawah layout publik saat tema gelap (`bg-slate-50` pada `<html>` dipindahkan ke container penuh).
   - Memperbaiki scroll konten utama (`#doc-reader-main`) pada tampilan dokumen publik agar dapat di-scroll independen dari sidebar kiri & TOC kanan.
