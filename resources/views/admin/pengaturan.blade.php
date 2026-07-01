@extends('admin.layout')
@section('title','Pengaturan')
@section('page-title','Pengaturan')
@section('page-sub','Kelola pengguna dan akun')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Manajemen Pengguna</div>
            <div class="card-subtitle">{{ $users->count() }} pengguna terdaftar</div>
        </div>
        <button class="btn btn-primary" onclick="openModal('tambah')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah User
        </button>
    </div>

    <table>
        <thead>
            <tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:32px;height:32px;border-radius:8px;background:var(--brown);color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;flex-shrink:0">
                            {{ strtoupper(substr($u->name,0,2)) }}
                        </div>
                        <span style="font-weight:600">{{ $u->name }}</span>
                    </div>
                </td>
                <td style="font-weight:700;color:var(--text-muted)">{{ $u->username }}</td>
                <td style="font-size:0.8rem;color:var(--text-muted)">{{ $u->email ?? '-' }}</td>
                <td>
                    <span class="badge {{ $u->role=='admin' ? 'badge-brown' : 'badge-blue' }}">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                <td style="font-size:0.78rem;color:var(--text-muted)">
                    {{ \Carbon\Carbon::parse($u->created_at)->format('d/m/Y') }}
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <button class="btn btn-outline btn-sm btn-icon" title="Edit"
                            onclick="openEdit({{ $u->id }},'{{ addslashes($u->name) }}','{{ $u->username }}','{{ $u->email }}','{{ $u->role }}')">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>
                        @if($u->id !== Auth::id())
                        <form method="POST" action="{{ route('admin.pengaturan.delete', $u->id) }}"
                              onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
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

{{-- MODAL TAMBAH / EDIT USER --}}
<div class="modal-overlay" id="modal-user">
    <div class="modal-box">
        <div class="modal-title" id="modal-user-title">Tambah User</div>
        <form method="POST" id="form-user" action="{{ route('admin.pengaturan.store') }}">
            @csrf
            <input type="hidden" name="_method" id="user-method" value="POST">
            <div class="form-row">
                <div class="form-group" style="grid-column:1/-1">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="u-name" class="form-control" placeholder="Nama lengkap" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="u-username" class="form-control" placeholder="username" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role" id="u-role" class="form-control">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email (opsional)</label>
                <input type="text" name="email" id="u-email" class="form-control" placeholder="email@contoh.com">
            </div>
            <div class="form-group">
                <label class="form-label" id="pw-label">Password</label>
                <input type="text" name="password" id="u-password" class="form-control" placeholder="Minimal 4 karakter">
                <div id="pw-hint" style="font-size:0.72rem;color:var(--text-muted);margin-top:4px"></div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeUserModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal() {
    document.getElementById('modal-user-title').textContent = 'Tambah User';
    document.getElementById('form-user').action = '{{ route("admin.pengaturan.store") }}';
    document.getElementById('user-method').value = 'POST';
    document.getElementById('pw-label').textContent = 'Password';
    document.getElementById('pw-hint').textContent = '';
    document.getElementById('u-password').required = true;
    ['name','username','email','password'].forEach(f => document.getElementById('u-'+f).value = '');
    document.getElementById('u-role').value = 'kasir';
    document.getElementById('modal-user').classList.add('show');
}
function openEdit(id, name, username, email, role) {
    document.getElementById('modal-user-title').textContent = 'Edit User';
    document.getElementById('form-user').action = `/admin/pengaturan/${id}`;
    document.getElementById('user-method').value = 'PUT';
    document.getElementById('u-name').value = name;
    document.getElementById('u-username').value = username;
    document.getElementById('u-email').value = email;
    document.getElementById('u-role').value = role;
    document.getElementById('u-password').value = '';
    document.getElementById('u-password').required = false;
    document.getElementById('pw-label').textContent = 'Password Baru';
    document.getElementById('pw-hint').textContent = 'Kosongkan jika tidak ingin mengubah password';
    document.getElementById('modal-user').classList.add('show');
}
function closeUserModal() { document.getElementById('modal-user').classList.remove('show'); }
document.getElementById('modal-user').addEventListener('click', function(e) {
    if (e.target === this) closeUserModal();
});
</script>
@endpush
