<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengerjaan - TaskMate</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { margin:0; background:#f5f3ff; color:#1f2937; }
        .sidebar { width:250px; height:100vh; background:#182746; position:fixed; left:0; top:0; padding:30px 20px; color:white; }
        .brand { font-size:22px; font-weight:800; margin-bottom:45px; } .brand span { color:#c4b5fd; }
        .menu a { display:block; color:#ddd6fe; text-decoration:none; padding:14px 16px; border-radius:10px; margin-bottom:10px; font-size:14px; }
        .menu a:hover,.menu a.active { background:#4338ca; color:white; }
        .logout { position:absolute; bottom:30px; left:20px; right:20px; }
        .logout button { width:100%; padding:13px; background:#ef4444; border:none; border-radius:9px; color:white; cursor:pointer; }
        .main { margin-left:250px; padding:35px; }
        .menu-toggle { display:none; background:#4f46e5; color:white; border:none; padding:10px 12px; border-radius:10px; cursor:pointer; font-size:20px; line-height:1; }
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.45); z-index:999; }
        .sidebar-overlay.show { display:block; }
        .page-head { display:flex; align-items:flex-start; gap:12px; margin-bottom:6px; }
        .page-head h1 { margin:0; }
        .card { background:white; padding:25px; border-radius:16px; margin-bottom:20px; box-shadow:0 4px 20px rgba(79,70,229,0.06); border:1px solid #ede9fe; }
        h1,h2 { margin-top:0; color:#312e81; } .subtitle { color:#6b7280; margin-top:6px; }
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:15px; margin:20px 0; }
        .stat { background:#f8f7ff; padding:18px; border-radius:10px; border:1px solid #ede9fe; }
        .stat p { color:#6b7280; margin:0 0 8px; } .stat h2 { margin:0; font-size:27px; }
        .progress-text { font-size:30px; font-weight:bold; color:#4f46e5; margin-bottom:12px; }
        .progress-fill { appearance:none; -webkit-appearance:none; display:block; width:100%; height:16px; border:0; border-radius:20px; overflow:hidden; background:#e5e7eb; }
        .progress-fill::-webkit-progress-bar { background:#e5e7eb; border-radius:20px; }
        .progress-fill::-webkit-progress-value { background:#6366f1; border-radius:20px; }
        .progress-fill::-moz-progress-bar { background:#6366f1; border-radius:20px; }
        .item { border-bottom:1px solid #ede9fe; padding:15px 0; } .item:last-child { border-bottom:none; }
        .status { color:#047857; font-weight:bold; margin-top:6px; }
        .tanggal { color:#6b7280; font-size:13px; margin-top:4px; }
        .empty { color:#6b7280; }
        @media(max-width:900px){
            .sidebar { left:-280px; top:0; width:260px; height:100vh; z-index:1000; transition:left .25s ease; }
            .sidebar.open { left:0; }
            .menu-toggle { display:inline-flex; align-items:center; justify-content:center; }
            .logout{position:static;margin-top:15px;}
            .main{margin-left:0;padding:20px;}
            .stats{grid-template-columns:1fr;}
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">Task<span>Mate</span></div>
    <nav class="menu">
        <a href="{{ route('dashboard') }}">⌂ Dashboard</a>
        <a href="{{ route('tugas.index') }}">📝 Daftar Tugas</a>
        <a href="{{ route('mata_kuliah.index') }}">📚 Mata Kuliah</a>
<a href="{{ route('riwayat.index') }}" class="active">🕘 Riwayat</a>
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
    <div class="card">
        <div class="page-head">
            <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">&#9776;</button>
            <div>
                <h1>Riwayat Pengerjaan Tugas</h1>
            </div>
        </div>
        <p class="subtitle">Lihat progres dan tugas yang sudah kamu selesaikan.</p>

        <div class="stats">
            <div class="stat"><p>Total Tugas</p><h2>{{ $total }}</h2></div>
            <div class="stat"><p>Selesai</p><h2>{{ $selesai }}</h2></div>
            <div class="stat"><p>Belum Selesai</p><h2>{{ $belum }}</h2></div>
        </div>

        <div class="progress-text">{{ $progres }}%</div>
        <progress class="progress-fill" value="{{ $progres }}" max="100">{{ $progres }}%</progress>
    </div>

    <div class="card">
        <h2>Daftar Tugas Selesai</h2>
        @forelse($riwayat as $item)
            <div class="item">
                <div><strong>{{ $item->nama_tugas }}</strong></div>
                <div class="status">{{ ucfirst($item->status) }}</div>
                <div class="tanggal">Selesai pada: {{ $item->tanggal_pengerjaan ? \Carbon\Carbon::parse($item->tanggal_pengerjaan)->format('d M Y H:i') : '-' }}</div>
            </div>
        @empty
            <p class="empty">Belum ada tugas yang selesai.</p>
        @endforelse
    </div>
</main>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>
<script>
function toggleSidebar(force){var sidebar=document.querySelector('.sidebar');var overlay=document.getElementById('sidebarOverlay');if(!sidebar||!overlay)return;var isOpen=typeof force==='boolean'?force:!sidebar.classList.contains('open');sidebar.classList.toggle('open',isOpen);overlay.classList.toggle('show',isOpen);}
</script>

</body>
</html>