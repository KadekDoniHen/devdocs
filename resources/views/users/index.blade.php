@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">Manajemen Tim &amp; User</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kelola akun anggota tim yang dapat login dan berkolaborasi di DevDocs (khusus Admin).</p>
        </div>

        <button type="button" onclick="document.getElementById('modal-create-user').classList.remove('hidden')"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            <span>Tambah User Baru</span>
        </button>
    </div>

    <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg overflow-hidden">
        <div class="p-5 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Daftar Anggota Tim</h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $users->count() }} akun terdaftar</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-zinc-50 dark:bg-zinc-800/60 border-b border-zinc-200 dark:border-zinc-800 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <th class="px-5 py-3">Anggota</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Role Sistem</th>
                        <th class="px-5 py-3">Kontribusi</th>
                        <th class="px-5 py-3">Bergabung</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800 text-xs">
                    @foreach ($users as $teamUser)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/40 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-md bg-zinc-200 dark:bg-zinc-700 text-zinc-800 dark:text-zinc-200 font-semibold text-[11px] flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($teamUser->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $teamUser->name }}</span>
                                        @if ($teamUser->id === Auth::id())
                                            <span class="ml-1.5 text-[10px] font-medium px-1.5 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400">Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-zinc-600 dark:text-zinc-300">{{ $teamUser->email }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium {{ $teamUser->role === 'admin' ? 'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-500/30' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700' }}">
                                    {{ $teamUser->role === 'admin' ? 'Admin' : 'Member' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-zinc-500 dark:text-zinc-400">
                                {{ $teamUser->projects_count }} proyek &bull; {{ $teamUser->documents_count }} dokumen
                            </td>
                            <td class="px-5 py-3.5 text-zinc-500 dark:text-zinc-400">
                                {{ $teamUser->created_at->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                        onclick="openEditUserModal({{ $teamUser->id }}, '{{ addslashes($teamUser->name) }}', '{{ addslashes($teamUser->email) }}', '{{ $teamUser->role }}')"
                                        class="px-2.5 py-1 text-xs font-medium text-zinc-700 dark:text-zinc-200 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 rounded-md transition">
                                        Edit
                                    </button>

                                    @if ($teamUser->id !== Auth::id())
                                        <form action="{{ route('users.destroy', $teamUser) }}" method="POST" onsubmit="return confirm('Hapus user {{ addslashes($teamUser->name) }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 hover:bg-red-100 dark:hover:bg-red-500/20 rounded-md transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal: Create User --}}
<div id="modal-create-user" class="hidden fixed inset-0 z-50 bg-zinc-950/60 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-zinc-900 rounded-lg max-w-md w-full p-6 shadow-xl border border-zinc-200 dark:border-zinc-800">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Tambah User Baru</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Buat akun baru untuk anggota tim Anda.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-create-user').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 px-1.5 py-0.5 rounded hover:bg-zinc-100 dark:hover:bg-zinc-800 transition" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="create-user-name" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" id="create-user-name" required placeholder="Contoh: Budi Santoso"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div>
                <label for="create-user-email" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Alamat Email *</label>
                <input type="email" name="email" id="create-user-email" required placeholder="budi@tim.local"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div>
                <label for="create-user-password" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Password Awal * (Min. 6 karakter)</label>
                <input type="password" name="password" id="create-user-password" required minlength="6" placeholder="Masukkan password awal"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div>
                <label for="create-user-role" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Role Sistem</label>
                <select name="role" id="create-user-role" class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                    <option value="member" selected>Member (Akses sesuai proyek yang dibagikan)</option>
                    <option value="admin">Admin (Kelola semua proyek &amp; user)</option>
                </select>
            </div>

            <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-create-user').classList.add('hidden')" class="px-3.5 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100">
                    Batal
                </button>
                <button type="submit" class="px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit User --}}
<div id="modal-edit-user" class="hidden fixed inset-0 z-50 bg-zinc-950/60 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-zinc-900 rounded-lg max-w-md w-full p-6 shadow-xl border border-zinc-200 dark:border-zinc-800">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">Edit Data User</h3>
            <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')" class="text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 px-1.5 py-0.5 rounded hover:bg-zinc-100 dark:hover:bg-zinc-800 transition" aria-label="Tutup">&times;</button>
        </div>

        <form id="edit-user-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit-user-name" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" id="edit-user-name" required
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div>
                <label for="edit-user-email" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Alamat Email *</label>
                <input type="email" name="email" id="edit-user-email" required
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div>
                <label for="edit-user-role" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Role Sistem</label>
                <select name="role" id="edit-user-role" class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
                    <option value="member">Member (User Biasa)</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div>
                <label for="edit-user-password" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Reset Password Baru (Opsional)</label>
                <input type="password" name="password" id="edit-user-password" minlength="6" placeholder="Kosongkan jika tidak ingin mengganti password"
                    class="w-full px-3 py-2 bg-white dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 focus:border-blue-600 rounded-md text-sm text-zinc-900 dark:text-zinc-100 outline-none">
            </div>

            <div class="pt-3 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')" class="px-3.5 py-2 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100">
                    Batal
                </button>
                <button type="submit" class="px-3.5 py-2 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditUserModal(id, name, email, role) {
        const form = document.getElementById('edit-user-form');
        form.action = `/users/${id}`;
        document.getElementById('edit-user-name').value = name;
        document.getElementById('edit-user-email').value = email;
        document.getElementById('edit-user-role').value = role === 'admin' ? 'admin' : 'member';
        document.getElementById('edit-user-password').value = '';
        document.getElementById('modal-edit-user').classList.remove('hidden');
    }
</script>
@endpush
@endsection
