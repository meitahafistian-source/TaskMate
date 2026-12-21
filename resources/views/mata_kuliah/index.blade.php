<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah - TaskMate</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', sans-serif; }
        body { background:#f5f3ff; color:#253352; }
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
        .card,.content-box { background:white; padding:25px; border-radius:16px; box-shadow:0 4px 20px rgba(79,70,229,0.06); border:1px solid #ede9fe; min-width:0; }
        .card p { color:#6b7280; font-size:14px; margin-bottom:15px; } .card h2 { font-size:32px; color:#312e81; }
        .card.total { border-left:5px solid #6366f1; } .card.dosen { border-left:5px solid #f59e0b; } .card.semester { border-left:5px solid #10b981; }
        .content { display:grid; grid-template-columns:minmax(260px,0.8fr) minmax(0,1.7fr); gap:20px; align-items:start; }
        .content-box h3 { font-size:18px; margin-bottom:20px; color:#312e81; }
        label { display:block; font-size:13px; font-weight:600; margin:14px 0 7px; color:#374151; }
        input,select { width:100%; padding:11px; border:1px solid #ddd6fe; border-radius:8px; font-size:14px; background:white; color:#1f2937; }
        input:focus,select:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.12); }
        .btn-primary { width:100%; padding:12px; margin-top:20px; background:#4f46e5; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
        .btn-primary:hover { background:#4338ca; }
        .table-wrapper { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:450px; }
        th,td { text-align:left; padding:14px 10px; border-bottom:1px solid #ede9fe; font-size:13px; vertical-align:top; }
        th { color:#6b7280; font-weight:600; }
        .btn-edit { background:#ede9fe; color:#4338ca; border:none; padding:7px 10px; border-radius:7px; cursor:pointer; margin-bottom:5px; font-weight:600; }
        .btn-delete { background:#fee2e2; color:#b91c1c; border:none; padding:7px 10px; border-radius:7px; cursor:pointer; font-weight:600; }
        .alert { background:#ecfdf5; color:#047857; padding:13px; border-radius:8px; margin-bottom:20px; border:1px solid #bbf7d0; }
        .empty { text-align:center; color:#6b7280; padding:30px; }
        .modal { display:none; position:fixed; inset:0; background:rgba(49,46,129,.35); z-index:10; justify-content:center; align-items:center; padding:20px; }
        .modal-content { background:white; width:100%; max-width:450px; padding:25px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,.12); }
        .modal-actions { display:flex; gap:10px; margin-top:20px; }
        .modal-actions button { flex:1; padding:11px; border:0; border-radius:8px; cursor:pointer; font-weight:600; }
        .btn-save { background:#4f46e5; color:white; } .btn-cancel { background:#e5e7eb; color:#333; }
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
        <a href="{{ route('tugas.index') }}">📝 Daftar Tugas</a>
        <a href="{{ route('mata_kuliah.index') }}" class="active">📚 Mata Kuliah</a>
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
                <h1>Mata Kuliah</h1>
            <p>Kelola daftar mata kuliah yang kamu ambil.</p>
            </div>
        </div>
        <div class="user">{{ Auth::user()->nama_pengguna }}</div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" style="background:#fee2e2;color:#991b1b;border-color:#fecaca;">
            Periksa kembali data yang kamu masukkan.
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cards">
        <div class="card total"><p>Total Mata Kuliah</p><h2>{{ $mataKuliah->count() }}</h2></div>
        <div class="card dosen"><p>Jumlah Dosen</p><h2>{{ $mataKuliah->pluck('dosen')->filter()->unique()->count() }}</h2></div>
        <div class="card semester"><p>Jumlah Semester</p><h2>{{ $mataKuliah->pluck('semester')->filter()->unique()->count() }}</h2></div>
    </div>

    <div class="content">
        <div class="content-box">
            <h3>Tambah Mata Kuliah</h3>
            <form action="{{ route('mata_kuliah.store') }}" method="POST">
                @csrf
                <label>Nama Mata Kuliah</label>
                <input type="text" name="nama_matkul" value="{{ old('nama_matkul') }}" placeholder="Contoh: Sistem Operasi" required>

                <label>Nama Dosen</label>
                <input type="text" name="dosen" value="{{ old('dosen') }}" placeholder="Masukkan nama dosen" required>

                <label>Semester</label>
                <select name="semester" required>
                    <option value="">Pilih semester</option>
                    @for($i = 1; $i <= 8; $i++)
                        <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn-primary">Simpan Mata Kuliah</button>
            </form>
        </div>

        <div class="content-box">
            <h3>Daftar Mata Kuliah</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>No</th><th>Nama Mata Kuliah</th><th>Dosen</th><th>Semester</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    @forelse($mataKuliah as $matkul)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $matkul->nama_matkul }}</td>
                            <td>{{ $matkul->dosen }}</td>
                            <td>{{ $matkul->semester }}</td>
                            <td>
                                <button type="button" class="btn-edit"
                                     onclick="bukaEdit(this)"
                                     data-id="{{ $matkul->id }}"
                                     data-nama="{{ $matkul->nama_matkul }}"
                                     data-dosen="{{ $matkul->dosen }}"
                                     data-semester="{{ $matkul->semester }}">
                                     Edit
                                </button>

                                <form action="{{ route('mata_kuliah.destroy', $matkul->id) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Belum ada mata kuliah. Silakan tambahkan mata kuliah baru.</td></tr>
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


<div class="modal" id="modalEdit">
    <div class="modal-content">
        <h3>Edit Mata Kuliah</h3>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_matkul" id="editNama" required>

            <label>Nama Dosen</label>
            <input type="text" name="dosen" id="editDosen" required>

            <label>Semester</label>
            <select name="semester" id="editSemester" required>
                @for($i = 1; $i <= 8; $i++)
                    <option value="{{ $i }}">Semester {{ $i }}</option>
                @endfor
            </select>

            <div class="modal-actions">
                <button type="submit" class="btn-save">Simpan Perubahan</button>
                <button type="button" class="btn-cancel" onclick="tutupEdit()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaEdit(btn) {
        document.getElementById('formEdit').action = '/mata-kuliah/' + btn.dataset.id;
        document.getElementById('editNama').value = btn.dataset.nama;
        document.getElementById('editDosen').value = btn.dataset.dosen;
        document.getElementById('editSemester').value = btn.dataset.semester;
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function tutupEdit() {
        document.getElementById('modalEdit').style.display = 'none';
    }

    document.getElementById('modalEdit').addEventListener('click', function(event) {
        if (event.target === this) tutupEdit();
    });
</script>
</body>
</html>