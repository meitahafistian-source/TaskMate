<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - TaskMate</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', sans-serif; }
        body { background:#f5f3ff; color:#1f2937; }
        .sidebar { width:250px; height:100vh; background:#182746; position:fixed; left:0; top:0; padding:30px 20px; color:white; }
        .brand { font-size:22px; font-weight:800; margin-bottom:45px; letter-spacing:.2px; }
        .brand span { color:#c4b5fd; }
        .menu a { display:block; color:#ddd6fe; text-decoration:none; padding:14px 16px; border-radius:10px; margin-bottom:10px; font-size:14px; }
        .menu a:hover,.menu a.active { background:#4338ca; color:white; }
        .logout { position:absolute; bottom:30px; left:20px; right:20px; }
        .logout button { width:100%; padding:13px; background:#ef4444; border:none; border-radius:9px; color:white; cursor:pointer; font-size:14px; }
        .main { margin-left:250px; padding:35px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:35px; gap:15px; }
        .topbar h1 { font-size:28px; color:#312e81; } .topbar p { color:#6b7280; margin-top:6px; font-size:14px; }
        .user { background:white; padding:12px 18px; border-radius:12px; box-shadow:0 3px 15px rgba(79,70,229,0.08); font-size:14px; color:#4338ca; font-weight:600; }
        .content { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:20px; align-items:start; }
        .content-box { background:white; padding:25px; border-radius:16px; box-shadow:0 4px 20px rgba(79,70,229,0.06); border:1px solid #ede9fe; }
        .content-box h3 { font-size:18px; margin-bottom:8px; color:#312e81; }
        .content-box .sub { color:#6b7280; font-size:13px; margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:600; margin:14px 0 7px; color:#374151; }
        input,textarea { width:100%; padding:11px; border:1px solid #ddd6fe; border-radius:8px; font-size:14px; background:white; color:#1f2937; }
        input:focus,textarea:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.12); }
        textarea { resize:vertical; min-height:110px; }
        .btn-primary { width:100%; padding:12px; margin-top:20px; background:#4f46e5; color:white; border:none; border-radius:8px; cursor:pointer; font-size:14px; font-weight:600; }
        .btn-primary:hover { background:#4338ca; }
        .btn-secondary { padding:10px 14px; background:#eef2ff; color:#4338ca; border:none; border-radius:8px; cursor:pointer; font-size:13px; font-weight:600; }
        .btn-secondary:hover { background:#e0e7ff; }
        .btn-ghost { padding:10px 14px; background:#f3f4f6; color:#374151; border:none; border-radius:8px; cursor:pointer; font-size:13px; font-weight:600; }
        .alert { background:#ecfdf5; color:#047857; padding:13px; border-radius:8px; margin-bottom:20px; border:1px solid #bbf7d0; }
        .alert.error { background:#fee2e2; color:#991b1b; border-color:#fecaca; }
        .profile-head { display:flex; align-items:center; gap:18px; margin-bottom:20px; }
        .avatar { width:92px; height:92px; border-radius:50%; object-fit:cover; border:3px solid #ede9fe; background:#eef2ff; display:flex; align-items:center; justify-content:center; color:#6366f1; font-weight:700; font-size:30px; flex-shrink:0; }
        .profile-name { font-size:22px; font-weight:700; color:#312e81; }
        .profile-email { color:#6b7280; font-size:14px; margin-top:4px; }
        .info-list { margin-top:10px; }
        .info-row { padding:12px 0; border-bottom:1px solid #ede9fe; }
        .info-row:last-child { border-bottom:none; padding-bottom:0; }
        .info-label { font-size:12px; color:#6b7280; margin-bottom:4px; text-transform:uppercase; letter-spacing:.3px; }
        .info-value { font-size:14px; color:#1f2937; white-space:pre-wrap; }
        .actions { display:flex; gap:10px; margin-top:20px; flex-wrap:wrap; }
        .muted { color:#6b7280; font-size:12px; margin-top:6px; }
        .divider { height:1px; background:#ede9fe; margin:18px 0; }
        .hidden { display:none; }
        .menu-toggle { display:none; background:#4f46e5; color:white; border:none; padding:10px 12px; border-radius:10px; cursor:pointer; font-size:20px; line-height:1; }
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.45); z-index:999; }
        .sidebar-overlay.show { display:block; }
        .topbar-left { display:flex; align-items:flex-start; gap:12px; }
        @media(max-width:1000px){ .content{grid-template-columns:1fr;} }
        @media(max-width:700px){
            .sidebar{left:-280px; top:0; width:260px; height:100vh; z-index:1000; transition:left .25s ease; padding:24px 20px;}
            .sidebar.open{left:0;}
            .menu-toggle{display:inline-flex; align-items:center; justify-content:center;}
            .brand{margin-bottom:20px;}
            .logout{position:static;margin-top:15px;}
            .main{margin-left:0;padding:16px;}
            .topbar{align-items:flex-start;flex-direction:column; margin-bottom:20px;}
            .topbar-left{width:100%;}
            .topbar h1{font-size:24px;}
            .user{width:100%;}
            .profile-head{flex-direction:column;align-items:flex-start;}
            .content-box{padding:18px;}
            .actions{flex-direction:column;}
            .actions .btn-primary,.actions .btn-secondary,.actions .btn-ghost{width:100% !important;}
            #passwordSection form{max-width:100% !important;}
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">Task<span>Mate</span></div>
    <nav class="menu">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('tugas.index') }}">Daftar Tugas</a>
        <a href="{{ route('mata_kuliah.index') }}">Mata Kuliah</a>
        <a href="{{ route('riwayat.index') }}">Riwayat</a>
        <a href="{{ route('profile.edit') }}" class="active">Profil</a>
    </nav>
    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="topbar-left">
            <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">&#9776;</button>
            <div>
                <h1>Profil Saya</h1>
                <p>Lihat informasi akunmu. Klik tombol edit jika ingin mengubah data.</p>
            </div>
        </div>
        <div class="user">{{ Auth::user()->nama_pengguna }}</div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul style="margin-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $profileError = $errors->has('nama_pengguna') || $errors->has('email') || $errors->has('bio') || $errors->has('foto');
        $passwordError = $errors->has('current_password') || ($errors->has('password') && !$errors->has('foto'));
        $showEdit = $profileError || request('edit') == '1';
        $showPassword = $passwordError || request('edit') == 'password';
    @endphp

    <div class="content">
        <div class="content-box">
            <h3>Informasi Profil</h3>
            <p class="sub">Detail akun kamu saat ini.</p>

            <div class="profile-head">
                @if(!empty($user->foto))
                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto profil" class="avatar">
                @else
                    <div class="avatar">{{ strtoupper(substr($user->nama_pengguna ?? 'U', 0, 1)) }}</div>
                @endif
                <div>
                    <div class="profile-name">{{ $user->nama_pengguna }}</div>
                    <div class="profile-email">{{ $user->email }}</div>
                </div>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <div class="info-label">Nama</div>
                    <div class="info-value">{{ $user->nama_pengguna }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Bio</div>
                    <div class="info-value">{{ $user->bio ?: '-' }}</div>
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn-secondary" id="btnEditProfil" onclick="toggleSection('editProfilSection')">Edit Profil</button>
                <button type="button" class="btn-ghost" id="btnEditPassword" onclick="toggleSection('passwordSection')">Ganti Password</button>
            </div>

            <div class="divider"></div>

            <div style="border:1px solid #fecaca; background:#fff7f7; border-radius:12px; padding:16px;">
                <h3 style="color:#b91c1c; margin-bottom:6px; font-size:16px;">Hapus Akun</h3>
                <p class="sub" style="margin-bottom:12px;">Tindakan ini permanen. Semua data akun (tugas, mata kuliah, riwayat) akan dihapus.</p>

                <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    @method('DELETE')

                    <label for="delete_password">Konfirmasi Password</label>
                    <input type="password" id="delete_password" name="password" placeholder="Masukkan password untuk konfirmasi" required>

                    <button type="submit" class="btn-primary" style="background:#dc2626; padding:12px 18px;">Hapus Akun Saya</button>
                </form>
            </div>
        </div>

        <div class="content-box {{ $showEdit ? '' : 'hidden' }}" id="editProfilSection">
            <h3>Edit Profil</h3>
            <p class="sub">Ubah data profil lalu simpan.</p>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <label for="foto">Foto Profil</label>
                <input type="file" id="foto" name="foto" accept="image/*">
                <div class="muted">Format: JPG, JPEG, PNG, WEBP. Maks. 2MB. Kosongkan jika tidak ingin ganti foto.</div>

                <div class="divider"></div>

                <label for="nama_pengguna">Nama</label>
                <input type="text" id="nama_pengguna" name="nama_pengguna" value="{{ old('nama_pengguna', $user->nama_pengguna) }}" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>

                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" placeholder="Tulis bio singkat...">{{ old('bio', $user->bio ?? '') }}</textarea>

                <div class="actions">
                    <button type="submit" class="btn-primary" style="margin-top:0; padding:12px 18px;">Simpan Perubahan</button>
                    <button type="button" class="btn-ghost" onclick="toggleSection('editProfilSection', true)">Batal</button>
                </div>
            </form>
        </div>

        <div class="content-box {{ $showPassword ? '' : 'hidden' }}" id="passwordSection" style="grid-column: 1 / -1;">
            <h3>Ganti Password</h3>
            <p class="sub">Gunakan password yang kuat untuk menjaga keamanan akun.</p>

            <form action="{{ route('profile.password') }}" method="POST" style="max-width:520px;">
                @csrf
                @method('PUT')

                <label for="current_password">Password Lama</label>
                <input type="password" id="current_password" name="current_password" required>

                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" required>
                <div class="muted">Minimal 8 karakter.</div>

                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>

                <div class="actions">
                    <button type="submit" class="btn-primary" style="margin-top:0; padding:12px 18px;">Update Password</button>
                    <button type="button" class="btn-ghost" onclick="toggleSection('passwordSection', true)">Batal</button>
                </div>
            </form>
        </div>
    </div>
</main>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>

<script>
function toggleSidebar(force) {
    var sidebar = document.querySelector('.sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    if (!sidebar || !overlay) return;
    var isOpen = typeof force === 'boolean' ? force : !sidebar.classList.contains('open');
    sidebar.classList.toggle('open', isOpen);
    overlay.classList.toggle('show', isOpen);
}
function toggleSection(id, forceHide) {
    var el = document.getElementById(id);
    if (!el) return;
    var shouldHide = typeof forceHide === 'boolean' ? forceHide : !el.classList.contains('hidden');
    if (shouldHide) {
        el.classList.add('hidden');
    } else {
        el.classList.remove('hidden');
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
</body>
</html>

