
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMate - To-Do Mahasiswa</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        primary: '#6366f1'
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') &&
            window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>

<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-white font-sans transition-colors duration-300">

    <!-- NAVBAR -->
    <nav class="fixed top-0 w-full z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="/" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-xl">
                    ✓
                </div>
                <span class="text-xl font-extrabold">Task<span class="text-indigo-600">Mate.</span></span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#beranda" class="hover:text-indigo-600">Beranda</a>
                <a href="#fitur" class="hover:text-indigo-600">Fitur</a>
                <a href="#tentang" class="hover:text-indigo-600">Tentang</a>
            </div>

            <div class="flex items-center gap-3">
                <button id="themeToggle"
                    class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <span id="themeIcon">🌙</span>
                </button>

                <a href="{{ url('/login') }}"
                    class="hidden sm:block text-sm font-semibold hover:text-indigo-600">
                    Masuk
                </a>

                <a href="{{ url('/register') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/20">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="beranda" class="pt-36 pb-24 px-6 overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

            <div>
                <div class="inline-flex items-center gap-2 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    ✨ Teman produktif mahasiswa
                </div>

                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                    Atur Tugasmu,<br>
                    Raih <span class="text-indigo-600">Mimpimu.</span>
                </h1>

                <p class="text-slate-500 dark:text-slate-400 text-lg leading-relaxed mb-8 max-w-lg">
                    Jangan biarkan tugas menumpuk! Kelola jadwal kuliah,
                    catat tugas, dan pantau progres belajarmu dalam satu
                    tempat yang praktis.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ url('/register') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-7 py-4 rounded-xl font-bold shadow-xl shadow-indigo-500/20 transition hover:-translate-y-1">
                        Mulai Sekarang →
                    </a>

                    <a href="#fitur"
                        class="border border-slate-300 dark:border-slate-700 px-7 py-4 rounded-xl font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        Pelajari Fitur
                    </a>
                </div>

                <div class="flex items-center gap-4 mt-10 text-sm text-slate-500 dark:text-slate-400">
                    <span>✓ Gratis digunakan</span>
                    <span>✓ Mudah digunakan</span>
                </div>
            </div>

            <!-- DASHBOARD PREVIEW -->
            <div class="relative">
                <div class="absolute -inset-5 bg-indigo-500/20 blur-3xl rounded-full"></div>

                <div class="relative bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-800 p-6">

                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <p class="text-sm text-slate-400">Dashboard</p>
                            <h3 class="text-xl font-bold">Aktivitas Saya</h3>
                        </div>
                        <div class="w-11 h-11 rounded-full bg-indigo-100 dark:bg-indigo-500/20 flex items-center justify-center text-xl">
                            🎓
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-indigo-50 dark:bg-indigo-500/10 rounded-2xl p-5">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Total Tugas</p>
                            <h2 class="text-3xl font-extrabold text-indigo-600 mt-2">12</h2>
                        </div>

                        <div class="bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl p-5">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Selesai</p>
                            <h2 class="text-3xl font-extrabold text-emerald-500 mt-2">8</h2>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold">Daftar Tugas</h3>
                        <span class="text-xs text-indigo-600 font-semibold">Lihat semua</span>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800">
                            <span class="text-emerald-500 text-xl">✓</span>
                            <div class="flex-1">
                                <p class="font-semibold text-sm line-through text-slate-400">Membuat makalah</p>
                                <p class="text-xs text-slate-400">Pemrograman Web</p>
                            </div>
                            <span class="text-xs text-emerald-500 font-semibold">Selesai</span>
                        </div>

                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800">
                            <span class="w-5 h-5 border-2 border-indigo-500 rounded-md"></span>
                            <div class="flex-1">
                                <p class="font-semibold text-sm">Presentasi kelompok</p>
                                <p class="text-xs text-slate-400">Sistem Informasi</p>
                            </div>
                            <span class="text-xs text-orange-500 font-semibold">Proses</span>
                        </div>

                        <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 dark:bg-slate-800">
                            <span class="w-5 h-5 border-2 border-indigo-500 rounded-md"></span>
                            <div class="flex-1">
                                <p class="font-semibold text-sm">Laporan praktikum</p>
                                <p class="text-xs text-slate-400">Basis Data</p>
                            </div>
                            <span class="text-xs text-red-500 font-semibold">Mendesak</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-semibold">Progress mingguan</span>
                            <span class="text-indigo-600 font-bold">75%</span>
                        </div>
                        <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full w-3/4 bg-indigo-600 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="fitur" class="py-24 bg-white dark:bg-slate-900 px-6">
        <div class="max-w-7xl mx-auto">

            <div class="text-center max-w-2xl mx-auto mb-16">
                <p class="text-indigo-600 font-bold mb-3">FITUR UNGGULAN</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4">
                    Semua Kebutuhanmu dalam Satu Tempat
                </h2>
                <p class="text-slate-500 dark:text-slate-400">
                    Bantu aktivitas perkuliahan menjadi lebih teratur dan produktif.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-2 transition">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-500/20 flex items-center justify-center text-3xl mb-6">
                        📝
                    </div>
                    <h3 class="text-xl font-bold mb-3">Kelola Tugas</h3>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                        Catat, edit, dan pantau semua tugas kuliah agar tidak ada pekerjaan yang terlewat.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-2 transition">
                    <div class="w-14 h-14 rounded-2xl bg-purple-100 dark:bg-purple-500/20 flex items-center justify-center text-3xl mb-6">
                        📚
                    </div>
                    <h3 class="text-xl font-bold mb-3">Mata Kuliah</h3>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                        Atur daftar mata kuliah dan hubungkan setiap tugas dengan mata kuliahnya.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-2 transition">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center text-3xl mb-6">
                        📊
                    </div>
                    <h3 class="text-xl font-bold mb-3">Pantau Progres</h3>
                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed">
                        Lihat perkembangan tugas dan tingkat produktivitasmu dengan lebih mudah.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="tentang" class="py-24 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="text-5xl mb-6">🎓</div>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-6">
                Kuliah Lebih Terarah,<br>
                Hidup Lebih Teratur.
            </h2>
            <p class="text-slate-500 dark:text-slate-400 text-lg leading-relaxed mb-8">
                TaskMate hadir sebagai solusi sederhana untuk membantu mahasiswa
                mengatur aktivitas akademik. Fokus pada hal yang penting,
                selesaikan tugas tepat waktu, dan capai targetmu.
            </p>

            <a href="{{ url('/register') }}"
                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-xl font-bold transition shadow-lg shadow-indigo-500/20">
                Buat Akun Gratis →
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 dark:border-slate-800 py-8 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="font-extrabold text-lg">
                Task<span class="text-indigo-600">Mate.</span>
            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400 text-center">
                © {{ date('Y') }} TaskMate. To-Do List Mahasiswa.
            </p>

            <a href="#beranda" class="text-sm text-indigo-600 font-semibold">
                Kembali ke atas ↑
            </a>
        </div>
    </footer>

    <!-- DARK MODE SCRIPT -->
    <script>
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');

        function updateThemeIcon() {
            themeIcon.textContent =
                document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
        }

        updateThemeIcon();

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');

            const isDark = document.documentElement.classList.contains('dark');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');

            updateThemeIcon();
        });
    </script>

</body>
</html>
