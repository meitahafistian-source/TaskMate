<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskMate</title>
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
        .menu-toggle { display:none; background:#4f46e5; color:white; border:none; padding:10px 12px; border-radius:10px; cursor:pointer; font-size:20px; line-height:1; }
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.45); z-index:999; }
        .sidebar-overlay.show { display:block; }
        .topbar-left { display:flex; align-items:flex-start; gap:12px; }
        .cards { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:30px; }
        .card,.content-box { background:white; padding:25px; border-radius:16px; box-shadow:0 4px 20px rgba(79,70,229,0.06); border:1px solid #ede9fe; }
        .card p { color:#6b7280; font-size:14px; margin-bottom:15px; } .card h2 { font-size:32px; color:#312e81; }
        .card.total { border-left:5px solid #6366f1; } .card.pending { border-left:5px solid #f59e0b; } .card.completed { border-left:5px solid #10b981; }
        .content { display:grid; grid-template-columns:1.4fr 1fr; gap:20px; align-items:start; }
        .content-box h3 { font-size:18px; margin-bottom:18px; color:#312e81; }
        .task-list { list-style:none; }
        .task-item { display:flex; justify-content:space-between; gap:12px; padding:14px 0; border-bottom:1px solid #ede9fe; }
        .task-item:last-child { border-bottom:none; }
        .task-title { font-weight:600; margin-bottom:4px; }
        .task-meta { font-size:12px; color:#6b7280; }
        .badge { display:inline-block; padding:6px 10px; border-radius:999px; font-size:12px; white-space:nowrap; font-weight:600; }
        .badge.belum { background:#fff7ed; color:#c2410c; } .badge.selesai { background:#ecfdf5; color:#047857; }
        .quick-actions a { display:block; text-decoration:none; padding:13px 14px; border-radius:10px; margin-bottom:10px; font-size:14px; font-weight:600; }
        .quick-actions a.primary { background:#4f46e5; color:white; }
        .quick-actions a.secondary { background:#eef2ff; color:#4338ca; }
        .empty { color:#6b7280; font-size:14px; padding:10px 0; }
        @media(max-width:1000px) { .content { grid-template-columns: 1fr; } .cards { grid-template-columns: 1fr; } }
        @media(max-width:700px) {
            .sidebar { left:-280px; top:0; width:260px; height:100vh; z-index:1000; transition:left .25s ease; }
            .sidebar.open { left:0; }
            .menu-toggle { display:inline-flex; align-items:center; justify-content:center; }
            .brand{margin-bottom:20px;} .logout{position:static;margin-top:15px;}
            .main { margin-left: 0; padding: 20px; }
            .topbar{flex-direction:column;align-items:flex-start;}
            .topbar-left{width:100%;}
            .user{width:100%;}
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">Task<span>Mate</span></div>
    <nav class="menu">
        <a href="{{ route('dashboard') }}" class="active">⌂ Dashboard</a>
        <a href="{{ route('tugas.index') }}">📝 Daftar Tugas</a>
        <a href="{{ route('mata_kuliah.index') }}">📚 Mata Kuliah</a>
<a href="{{ route('riwayat.index') }}">🕘 Riwayat</a>
        <a href="{{ route('profile.edit') }}">👤 Profil</a>
    </nav>
    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">↪ Logout</button>
        </form>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="topbar-left">
            <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">&#9776;</button>
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang kembali, {{ Auth::user()->nama_pengguna }}. Ini ringkasan aktivitasmu.</p>
            </div>
        </div>
        <div class="user">{{ Auth::user()->nama_pengguna }}</div>
    </div>

    <div class="cards">
        <div class="card total">
            <p>Total Tugas</p>
            <h2>{{ $totalTugas }}</h2>
        </div>
        <div class="card pending">
            <p>Belum Selesai</p>
            <h2>{{ $tugasBelum }}</h2>
        </div>
        <div class="card completed">
            <p>Selesai</p>
            <h2>{{ $tugasSelesai }}</h2>
        </div>
    </div>

    <div class="content">
        <div class="content-box">
            <h3>Tugas Terbaru</h3>
            @if($tugasTerbaru->isEmpty())
                <p class="empty">Belum ada tugas. Yuk tambah tugas pertamamu.</p>
            @else
                <ul class="task-list">
                    @foreach($tugasTerbaru as $tugas)
                        <li class="task-item">
                            <div>
                                <div class="task-title">{{ $tugas->nama_tugas ?? $tugas->deskripsi }}</div>
                                <div class="task-meta">
                                    {{ $tugas->mataKuliah->nama_matkul ?? 'Tanpa mata kuliah' }}
                                    @if($tugas->deadline)
                                        • Deadline {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                            <span class="badge {{ $tugas->status === 'selesai' ? 'selesai' : 'belum' }}">
                                {{ $tugas->status === 'selesai' ? 'Selesai' : 'Belum' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="content-box">
            <h3>Aksi Cepat</h3>
            <div class="quick-actions">
                <a class="primary" href="{{ route('tugas.index') }}">+ Kelola / Tambah Tugas</a>
                <a class="secondary" href="{{ route('mata_kuliah.index') }}">Kelola Mata Kuliah</a>
                <a class="secondary" href="{{ route('riwayat.index') }}">Lihat Riwayat Pengerjaan</a>
                <a class="secondary" href="{{ route('recovery.pin') }}">Atur PIN Pemulihan Password</a>
            </div>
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
</script>
</body>
</html>