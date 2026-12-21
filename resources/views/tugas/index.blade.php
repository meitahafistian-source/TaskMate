<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas - TaskMate</title>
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
        .content { display:grid; grid-template-columns:minmax(260px,0.8fr) minmax(0,1.7fr); gap:20px; align-items:start; }
        .content-box h3 { font-size:18px; margin-bottom:20px; color:#312e81; }
        label { display:block; font-size:13px; font-weight:600; margin:14px 0 7px; color:#374151; }
        input,textarea,select { width:100%; padding:11px; border:1px solid #ddd6fe; border-radius:8px; font-size:14px; background:white; color:#1f2937; }
        input:focus,textarea:focus,select:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.12); }
        textarea { resize:vertical; min-height:90px; }
        .btn-primary { width:100%; padding:12px; margin-top:20px; background:#4f46e5; color:white; border:none; border-radius:8px; cursor:pointer; font-size:14px; font-weight:600; }
        .btn-primary:hover { background:#4338ca; }
        .table-wrapper { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:850px; }
        th,td { text-align:left; padding:14px 10px; border-bottom:1px solid #ede9fe; font-size:13px; vertical-align:top; }
        th { color:#6b7280; font-weight:600; }
        .status { display:inline-block; padding:6px 11px; border-radius:20px; font-size:12px; white-space:nowrap; font-weight:600; }
        .status.belum { background:#fff7ed; color:#c2410c; } .status.selesai { background:#ecfdf5; color:#047857; }
        .btn-status,.btn-delete,.btn-small { border:none; padding:8px 11px; border-radius:7px; cursor:pointer; font-size:12px; margin:2px 0; font-weight:600; }
        .btn-status { background:#ede9fe; color:#4338ca; }
        .btn-status.is-done { background:#fef3c7; color:#b45309; }
        .btn-delete { background:#fee2e2; color:#b91c1c; }
        .btn-small { background:#4f46e5; color:white; margin-top:8px; }
        .alert { background:#ecfdf5; color:#047857; padding:13px; border-radius:8px; margin-bottom:20px; border:1px solid #bbf7d0; }
        .empty { text-align:center; color:#6b7280; padding:30px; }
        .progress-row { display:flex; gap:8px; align-items:center; }
        .progress-row input { width:80px; }
        .muted { color:#6b7280; font-size:12px; margin-top:4px; }
        details summary { cursor:pointer; color:#4f46e5; font-size:12px; margin-top:6px; font-weight:600; }
        .revisi-item { background:#f8f7ff; padding:10px; border-radius:8px; margin-top:8px; font-size:12px; border:1px solid #ede9fe; }
        @media(max-width:1100px){ .content{grid-template-columns:1fr;} }
        @media(max-width:900px){ .sidebar{width:200px;} .main{margin-left:200px;padding:25px;} .cards{grid-template-columns:1fr;} }
        @media(max-width:700px){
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
        <a href="{{ route('dashboard') }}">⌂ Dashboard</a>
        <a href="{{ route('tugas.index') }}" class="active">📝 Daftar Tugas</a>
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
                <h1>Daftar Tugas</h1>
            <p>Kelola tugasmu berdasarkan mata kuliahmu sendiri.</p>
            </div>
        </div>
        <div class="user">{{ Auth::user()->nama_pengguna }}</div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b;border-color:#fecaca;">
            <ul style="margin-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cards">
        <div class="card total"><p>Total Tugas</p><h2>{{ $tugas->count() }}</h2></div>
        <div class="card pending"><p>Belum Selesai</p><h2>{{ $tugas->where('status','belum')->count() }}</h2></div>
        <div class="card completed"><p>Selesai</p><h2>{{ $tugas->where('status','selesai')->count() }}</h2></div>
    </div>

    <div class="content">
        <div class="content-box">
            <h3>Tambah Tugas</h3>
            @if($mataKuliah->isEmpty())
                <p class="muted" style="margin-bottom:10px;">Kamu belum punya mata kuliah. Tambahkan mata kuliah dulu supaya tugas bisa dipilih per mata kuliah.</p>
                <a href="{{ route('mata_kuliah.index') }}" class="btn-primary" style="display:inline-block;text-align:center;text-decoration:none;">+ Tambah Mata Kuliah</a>
            @else
            <form action="{{ route('tugas.store') }}" method="POST">
                @csrf
                <label>Mata Kuliah</label>
                <select name="mata_kuliah_id" required>
                    <option value="">Pilih mata kuliah</option>
                    @foreach($mataKuliah as $mk)
                        <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                            {{ $mk->nama_matkul }}
                        </option>
                    @endforeach
                </select>

                <label>Nama Tugas</label>
                <input type="text" name="nama_tugas" value="{{ old('nama_tugas') }}" placeholder="Contoh: Laporan Praktikum 1">

                <label>Deskripsi</label>
                <textarea name="deskripsi" required placeholder="Detail tugas...">{{ old('deskripsi') }}</textarea>

                <label>Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}" required>

                <label>Status</label>
                <select name="status">
                    <option value="belum" {{ old('status','belum')=='belum' ? 'selected' : '' }}>Belum</option>
                    <option value="selesai" {{ old('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button type="submit" class="btn-primary">Simpan Tugas</button>
            </form>
            @endif
        </div>

        <div class="content-box">
            <h3>Daftar Tugas</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Mata Kuliah</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($tugas as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->nama_tugas ?? '-' }}</strong>
                                <div class="muted">{{ $item->deskripsi }}</div>
                                <details>
                                    <summary>Revisi ({{ $item->revisi->count() }})</summary>
                                    @foreach($item->revisi as $rev)
                                        <div class="revisi-item">
                                            <div><strong>Revisi {{ $rev->nomor_revisi }}</strong> - {{ $rev->status }}</div>
                                            <div>{{ $rev->catatan }}</div>
                                            <div class="muted">Deadline: {{ $rev->deadline ? \Carbon\Carbon::parse($rev->deadline)->format('d M Y') : '-' }}</div>
                                            <form action="{{ route('revisi.updateStatus', $rev->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('PATCH')
                                                <button class="btn-status {{ $rev->status === 'selesai' ? 'is-done' : '' }}" type="submit">{{ $rev->status === 'selesai' ? 'Batalkan' : 'Selesai' }}</button>
                                            </form>
                                            <form action="{{ route('revisi.destroy', $rev->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus revisi ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn-delete" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    @endforeach
                                    <form action="{{ route('tugas.storeRevisi', $item->id) }}" method="POST" style="margin-top:8px;">
                                        @csrf
                                        <label>Catatan revisi</label>
                                        <textarea name="catatan" required placeholder="Catatan revisi..."></textarea>
                                        <label>Deadline revisi (opsional)</label>
                                        <input type="date" name="deadline">
                                        <button class="btn-small" type="submit">Tambah Revisi</button>
                                    </form>
                                </details>
                            </td>
                            <td>{{ $item->mataKuliah->nama_matkul ?? '-' }}</td>
                            <td>{{ $item->deadline ? \Carbon\Carbon::parse($item->deadline)->format('d M Y') : '-' }}</td>
                            <td><span class="status {{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                            <td>
                                <div style="font-weight:700; color:#4c1d95;">{{ $item->progress ?? 0 }}%</div>
                                <div class="muted">Otomatis dari tugas & revisi</div>
                            </td>
                            <td>
                                <form action="{{ route('tugas.updateStatus', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button class="btn-status {{ $item->status === 'selesai' ? 'is-done' : '' }}" type="submit">
                                        {{ $item->status === 'selesai' ? 'Batalkan' : 'Selesai' }}
                                    </button>
                                </form>
                                <form action="{{ route('tugas.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-delete" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada tugas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar(false)"></div>
<script>
function toggleSidebar(force){var sidebar=document.querySelector('.sidebar');var overlay=document.getElementById('sidebarOverlay');if(!sidebar||!overlay)return;var isOpen=typeof force==='boolean'?force:!sidebar.classList.contains('open');sidebar.classList.toggle('open',isOpen);overlay.classList.toggle('show',isOpen);}
</script>

</body>
</html>