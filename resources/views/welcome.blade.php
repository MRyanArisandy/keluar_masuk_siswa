<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IZINKU - Platform Perizinan Keluar Masuk Siswa</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Theme Mode Initializer (Prevent FOUC) -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (!savedTheme && prefersDark) || (savedTheme === 'system' && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast-animate {
            animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @media print {
            aside, header, button, .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
            .print-area {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }

        /* ================================================================= */
        /* DARK MODE DYNAMIC OVERRIDES                                       */
        /* ================================================================= */
        html.dark {
            color-scheme: dark;
        }
        html.dark body {
            background-color: #0b0f19 !important;
            color: #f1f5f9 !important;
        }
        html.dark ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        html.dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
        html.dark ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
        html.dark #view-landing,
        html.dark #view-login {
            background-color: #0b0f19 !important;
        }
        html.dark .bg-white {
            background-color: #151d2e !important;
            color: #f8fafc !important;
        }
        html.dark .bg-white\/90 {
            background-color: rgba(21, 29, 46, 0.94) !important;
            color: #f8fafc !important;
        }
        html.dark .bg-white\/80 {
            background-color: rgba(21, 29, 46, 0.88) !important;
            color: #f8fafc !important;
        }
        html.dark .bg-white\/70 {
            background-color: rgba(15, 23, 42, 0.82) !important;
            color: #f8fafc !important;
        }
        html.dark .bg-slate-100,
        html.dark .bg-slate-100\/80 {
            background-color: #0b0f19 !important;
            color: #cbd5e1 !important;
        }
        html.dark .bg-slate-50,
        html.dark .bg-slate-50\/80,
        html.dark .bg-slate-50\/70,
        html.dark .bg-slate-50\/50,
        html.dark .bg-slate-50\/40,
        html.dark .bg-slate-50\/20 {
            background-color: #111827 !important;
            color: #cbd5e1 !important;
        }
        html.dark .bg-slate-200,
        html.dark .bg-slate-200\/80,
        html.dark .bg-slate-200\/70 {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        html.dark .border-slate-100,
        html.dark .border-slate-200,
        html.dark .border-slate-200\/60,
        html.dark .border-slate-200\/70,
        html.dark .border-slate-200\/80,
        html.dark .border-slate-200\/90,
        html.dark .border-slate-300 {
            border-color: #1e293b !important;
        }
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #1e293b !important;
        }
        html.dark .text-slate-800,
        html.dark .text-blue-900 {
            color: #f8fafc !important;
        }
        html.dark .text-slate-700 {
            color: #e2e8f0 !important;
        }
        html.dark .text-slate-600 {
            color: #cbd5e1 !important;
        }
        html.dark .text-slate-500 {
            color: #94a3b8 !important;
        }
        html.dark .text-slate-400 {
            color: #94a3b8 !important;
        }
        html.dark .text-blue-800 {
            color: #bfdbfe !important;
        }
        html.dark .text-blue-700 {
            color: #93c5fd !important;
        }
        html.dark .text-blue-600 {
            color: #60a5fa !important;
        }
        html.dark .text-emerald-900 {
            color: #a7f3d0 !important;
        }
        html.dark .text-emerald-700,
        html.dark .text-emerald-600 {
            color: #6ee7b7 !important;
        }
        html.dark .text-amber-900,
        html.dark .text-amber-800 {
            color: #fde68a !important;
        }
        html.dark .text-amber-700,
        html.dark .text-amber-600 {
            color: #fcd34d !important;
        }
        html.dark .text-rose-900,
        html.dark .text-rose-800 {
            color: #fecdd3 !important;
        }
        html.dark .text-rose-700,
        html.dark .text-rose-600 {
            color: #fda4af !important;
        }
        html.dark .text-indigo-600 {
            color: #a5b4fc !important;
        }
        html.dark header {
            background-color: #151d2e !important;
            border-color: #1e293b !important;
        }
        html.dark #sidebar {
            background-color: #0b0f19 !important;
            border-color: #1e293b !important;
        }
        html.dark input,
        html.dark select,
        html.dark textarea {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        html.dark input:read-only {
            background-color: #1e293b !important;
            color: #cbd5e1 !important;
        }
        html.dark .hover\:bg-white:hover,
        html.dark .hover\:bg-slate-50:hover,
        html.dark .hover\:bg-slate-50\/70:hover,
        html.dark .hover\:bg-slate-50\/80:hover,
        html.dark .hover\:bg-slate-100:hover,
        html.dark .hover\:bg-slate-100\/80:hover,
        html.dark .hover\:bg-slate-200:hover {
            background-color: #1e293b !important;
        }
        html.dark .hover\:bg-blue-50:hover,
        html.dark .hover\:bg-blue-50\/50:hover,
        html.dark .hover\:bg-blue-50\/70:hover {
            background-color: rgba(30, 58, 138, 0.35) !important;
        }
        html.dark .hover\:bg-rose-100:hover,
        html.dark .hover\:bg-rose-100\/80:hover {
            background-color: rgba(136, 19, 55, 0.45) !important;
        }
        html.dark tr.bg-slate-50 {
            background-color: #111827 !important;
        }
        html.dark .shadow-sm,
        html.dark .shadow-md,
        html.dark .shadow-lg,
        html.dark .shadow-xl,
        html.dark .shadow-2xl {
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5) !important;
        }
        html.dark #modal-calendar-day-detail > div,
        html.dark #modal-detail > div,
        html.dark #modal-bypass-konfirmasi > div,
        html.dark #modal-logout-confirm > div,
        html.dark #modal-tambah-user > div,
        html.dark #modal-tambah-kelas > div,
        html.dark #modal-lapor-gerbang > div {
            background-color: #151d2e !important;
            border-color: #1e293b !important;
        }
        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.94) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-pop-animate {
            animation: modalPopIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        html.dark tr.terlambat-row,
        html.dark div.terlambat-card {
            background-color: rgba(159, 18, 57, 0.28) !important;
            border-left: 4px solid #f43f5e !important;
        }
        html.dark tr.terlambat-row:hover,
        html.dark div.terlambat-card:hover {
            background-color: rgba(159, 18, 57, 0.42) !important;
        }
        html.dark #notification-dropdown,
        html.dark #profile-dropdown {
            background-color: #151d2e !important;
            border-color: #1e293b !important;
        }
        html.dark .bg-emerald-100 {
            background-color: rgba(6, 78, 59, 0.45) !important;
            color: #6ee7b7 !important;
            border-color: #065f46 !important;
        }
        html.dark .bg-amber-100 {
            background-color: rgba(120, 53, 15, 0.45) !important;
            color: #fcd34d !important;
            border-color: #78350f !important;
        }
        html.dark .bg-rose-100,
        html.dark .bg-rose-100\/80 {
            background-color: rgba(136, 19, 55, 0.45) !important;
            color: #fda4af !important;
            border-color: #881337 !important;
        }
        html.dark .bg-blue-100 {
            background-color: rgba(30, 58, 138, 0.45) !important;
            color: #93c5fd !important;
            border-color: #1e3a8a !important;
        }
        html.dark .bg-indigo-100 {
            background-color: rgba(49, 46, 129, 0.45) !important;
            color: #a5b4fc !important;
            border-color: #3730a3 !important;
        }
        html.dark .bg-emerald-50 {
            background-color: rgba(6, 78, 59, 0.25) !important;
            border-color: #065f46 !important;
            color: #a7f3d0 !important;
        }
        html.dark .bg-amber-50 {
            background-color: rgba(120, 53, 15, 0.25) !important;
            border-color: #78350f !important;
            color: #fde68a !important;
        }
        html.dark .bg-blue-50,
        html.dark .bg-blue-50\/70,
        html.dark .bg-blue-50\/50,
        html.dark .bg-blue-50\/40,
        html.dark .bg-blue-50\/20 {
            background-color: rgba(30, 58, 138, 0.25) !important;
            border-color: #1e3a8a !important;
            color: #bfdbfe !important;
        }
        html.dark .bg-rose-50,
        html.dark .bg-rose-50\/70,
        html.dark .bg-rose-50\/90 {
            background-color: rgba(136, 19, 55, 0.25) !important;
            border-color: #881337 !important;
            color: #fecdd3 !important;
        }
        html.dark .border-blue-200,
        html.dark .border-blue-200\/70,
        html.dark .border-blue-200\/80 {
            border-color: #1e3a8a !important;
        }
        html.dark .border-emerald-200 {
            border-color: #065f46 !important;
        }
        html.dark .border-amber-200,
        html.dark .border-amber-300 {
            border-color: #78350f !important;
        }
        html.dark .border-rose-200,
        html.dark .border-rose-300 {
            border-color: #881337 !important;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

    <!-- CONTAINER TOAST NOTIFICATION -->
    <div id="toast-container" class="fixed top-3 left-3 right-3 sm:left-auto sm:top-5 sm:right-5 z-[100] flex flex-col space-y-2.5 sm:max-w-sm sm:w-full pointer-events-none"></div>

    <!-- ================================================================= -->
    <!-- 0. LANDING PAGE (Halaman Awal - /)                                -->
    <!-- ================================================================= -->
    <div id="view-landing" class="{{ ($initialRoute ?? 'landing') === 'landing' ? '' : 'hidden' }} min-h-screen bg-slate-100 text-slate-800 flex flex-col">
        <!-- Top Navigation -->
        <nav class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
                <a href="/" onclick="navigateToLanding(event)" class="flex items-center space-x-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-600/25 shrink-0">
                        <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm sm:text-base font-extrabold tracking-tight text-slate-800 uppercase leading-none">IZINKU</div>
                        <div class="text-[10px] font-bold text-blue-600 truncate mt-0.5">SMK Negeri 1 • Perizinan Siswa</div>
                    </div>
                </a>

                <div class="flex items-center space-x-2 sm:space-x-3 shrink-0">
                    <button type="button" onclick="toggleTheme()" class="px-2.5 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-xl text-slate-700 transition-all flex items-center space-x-1.5 text-xs font-bold" title="Ubah Tema (Terang / Gelap)">
                        <i id="theme-landing-icon" data-lucide="moon" class="w-4 h-4 text-blue-600"></i>
                        <span id="theme-landing-label" class="hidden sm:inline">Mode Gelap</span>
                    </button>
                    <a href="/login" id="landing-nav-cta" onclick="handleLandingPrimaryAction(event)" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/25 transition-all flex items-center space-x-1.5">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span id="landing-nav-cta-text">Masuk Sistem</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="max-w-6xl mx-auto w-full px-4 sm:px-6 pt-10 pb-12 md:pt-16 md:pb-16">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl p-6 sm:p-10 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-700">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 mr-1.5"></i>
                        Platform Digital Perizinan Keluar Masuk Siswa
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-800 tracking-tight leading-tight">
                        Pantau &amp; Kelola Izin Keluar Masuk Siswa Lebih Tertib, Cepat, dan Transparan
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        <b class="text-slate-700">IZINKU</b> adalah aplikasi web terpadu untuk menggantikan surat izin kertas di sekolah. Mulai dari pengajuan izin siswa, verifikasi Guru Piket, konfirmasi gerbang oleh Satpam, hingga rekapitulasi laporan dan pengelolaan data oleh Administrator dalam satu sistem real-time.
                    </p>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                        <a href="/login" id="landing-hero-cta" onclick="handleLandingPrimaryAction(event)" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-blue-600/25 transition-all flex items-center justify-center space-x-2">
                            <i data-lucide="arrow-right-circle" class="w-4 h-4"></i>
                            <span id="landing-hero-cta-text">Masuk ke Portal Login</span>
                        </a>
                        <a href="#fitur-web" class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center space-x-2">
                            <i data-lucide="sparkles" class="w-4 h-4 text-blue-600"></i>
                            <span>Pelajari Fitur Web</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs font-extrabold text-slate-800">Jam Operasional</div>
                        <div class="text-[11px] text-slate-500 font-medium">Terbatas 07:00 – 15:30 WIB dengan validasi jam kembali otomatis.</div>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs font-extrabold text-slate-800">Approval Terkontrol</div>
                        <div class="text-[11px] text-slate-500 font-medium">Persetujuan izin hanya diproses oleh Guru Piket berwenang.</div>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs font-extrabold text-slate-800">Deteksi Terlambat</div>
                        <div class="text-[11px] text-slate-500 font-medium">Otomatis menandai status TERLAMBAT jika melewati batas kembali.</div>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-1.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                            <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs font-extrabold text-slate-800">Rekap per Kelas</div>
                        <div class="text-[11px] text-slate-500 font-medium">Rekap izin terorganisir untuk Kelas 10, 11, 12 dan cetak laporan.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fungsi & Fitur Web Section -->
        <section id="fitur-web" class="max-w-6xl mx-auto w-full px-4 sm:px-6 pb-12 space-y-8">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-100 text-blue-700">Fungsi &amp; Fitur Utama</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Satu Platform untuk Seluruh Alur Perizinan Sekolah</h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium">Setiap pengguna login cukup menggunakan NISN/NIP, lalu sistem mengarahkan otomatis ke halaman sesuai perannya.</p>
            </div>

            <!-- 4 Role Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800">Siswa</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Mengajukan permohonan izin keluar dengan validasi waktu, memantau status persetujuan (Pending/Disetujui/Ditolak), serta melihat riwayat izin.</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800">Guru Piket</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Memproses persetujuan atau penolakan pengajuan izin siswa, mengonfirmasi kepulangan, melihat kalender izin, dan mencetak laporan.</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800">Satpam Gerbang</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Memantau daftar siswa yang sedang di luar sekolah pada Pos Gerbang dan mencatat jam kembali aktual atau bypass manual.</p>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800">Administrator</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Menambah data kelas, murid baru, dan petugas, memantau rekap izin per tingkatan kelas (10, 11, 12), serta mencetak laporan rekapitulasi.</p>
                </div>
            </div>

            <!-- Alur Kerja Singkat -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-800 mb-4">Alur Penggunaan Sistem</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                        <div class="font-extrabold text-blue-600">01. Login NISN / NIP</div>
                        <p class="text-slate-500 font-medium">Masuk melalui halaman login terpadu tanpa memilih peran secara manual.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                        <div class="font-extrabold text-blue-600">02. Pengajuan &amp; Validasi</div>
                        <p class="text-slate-500 font-medium">Siswa mengisi jam keluar &amp; estimasi kembali (wajib setelah jam keluar) serta alasan izin.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                        <div class="font-extrabold text-blue-600">03. Persetujuan &amp; Gerbang</div>
                        <p class="text-slate-500 font-medium">Guru Piket menyetujui izin, lalu Satpam/Guru mengonfirmasi saat siswa kembali.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                        <div class="font-extrabold text-blue-600">04. Rekap &amp; Audit</div>
                        <p class="text-slate-500 font-medium">Admin memantau statistik, mengelola data siswa/kelas, dan mencetak arsip laporan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="mt-auto border-t border-slate-200/80 bg-white/80 py-5 px-4 text-center text-xs text-slate-400 font-medium">
            © 2026 IZINKU • SMK Negeri 1 — Platform Perizinan Keluar Masuk Siswa.
        </footer>
    </div>

    <!-- ================================================================= -->
    <!-- 1. HALAMAN LOGIN (/login)                                         -->
    <!-- ================================================================= -->
    <div id="view-login" class="{{ ($initialRoute ?? 'landing') === 'login' ? '' : 'hidden' }} min-h-screen flex items-center justify-center p-3 sm:p-4 bg-slate-100 relative">
        <!-- Back to Landing & Floating Theme Switcher on Login Page -->
        <div class="fixed top-3 left-3 sm:top-5 sm:left-5 z-40">
            <a href="/" onclick="navigateToLanding(event)" class="px-3 py-1.5 sm:px-3.5 sm:py-2 bg-white/90 backdrop-blur-md border border-slate-200 rounded-xl sm:rounded-2xl shadow-lg hover:bg-white text-slate-700 transition-all inline-flex items-center space-x-1.5 text-[11px] sm:text-xs font-bold">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-600"></i>
                <span>Beranda</span>
            </a>
        </div>
        <div class="fixed top-3 right-3 sm:top-5 sm:right-5 z-40">
            <button onclick="toggleTheme()" class="px-3 py-1.5 sm:px-3.5 sm:py-2 bg-white/90 backdrop-blur-md border border-slate-200 rounded-xl sm:rounded-2xl shadow-lg hover:bg-white text-slate-700 transition-all flex items-center space-x-1.5 text-[11px] sm:text-xs font-bold" title="Ubah Tema (Terang / Gelap)">
                <i id="theme-login-icon" data-lucide="moon" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-600"></i>
                <span id="theme-login-label">Mode Gelap</span>
            </button>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 max-w-4xl w-full overflow-hidden grid grid-cols-1 md:grid-cols-2 my-10 md:my-0">

            <!-- LEFT PANEL: Branding & School Illustration (Compact on Mobile) -->
            <div class="bg-slate-50/80 px-5 py-4 md:p-8 flex flex-col justify-between items-center text-center border-b md:border-b-0 md:border-r border-slate-200/80">
                <div class="w-full md:pt-4 flex md:block items-center justify-center gap-3">
                    <div class="w-10 h-10 md:w-14 md:h-14 rounded-xl md:rounded-2xl bg-blue-600 text-white flex items-center justify-center md:mx-auto md:mb-4 shadow-lg shadow-blue-600/30 shrink-0">
                        <i data-lucide="graduation-cap" class="w-5 h-5 md:w-8 md:h-8"></i>
                    </div>
                    <div class="text-left md:text-center">
                        <h1 class="text-base sm:text-lg md:text-2xl font-extrabold text-slate-800 tracking-tight leading-tight uppercase">
                            IZINKU
                        </h1>
                        <p class="text-[11px] md:text-xs font-bold text-blue-600 mt-0.5 leading-snug">Platform Perizinan Keluar Masuk Siswa</p>
                        <p class="text-[10px] font-semibold text-slate-400 mt-0.5 uppercase tracking-wider">SMK NEGERI 1</p>
                    </div>
                </div>

                <div class="hidden md:block my-6 w-full max-w-[260px]">
                    <img src="/images/school_illustration.png" alt="SMK Negeri 1" class="w-full h-auto rounded-2xl shadow-sm border border-slate-200/60 object-cover" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1562774053-701939374585?w=500&q=80'">
                </div>

                <div class="hidden md:block text-[11px] text-slate-400 font-medium pb-2">
                    © 2025 SMK Negeri 1. All rights reserved.
                </div>
            </div>

            <!-- RIGHT PANEL: Single NISN/NIP Login Form -->
            <div class="p-4 sm:p-6 md:p-8 flex flex-col justify-center">
                <div class="bg-slate-50/70 rounded-2xl border border-slate-200/90 p-4 sm:p-6 shadow-sm">
                    <div class="mb-3.5 sm:mb-5">
                        <span class="inline-flex items-center px-2.5 py-0.5 sm:py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 mb-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 mr-1"></i>
                            Portal Autentikasi Terpadu
                        </span>
                        <h2 id="login-form-title" class="text-base sm:text-lg font-extrabold text-slate-800">Masuk ke Sistem Perizinan</h2>
                        <p id="login-form-sub" class="text-[11px] sm:text-xs text-slate-500 font-medium mt-0.5 leading-snug">Gunakan NISN atau NIP Anda. Sistem otomatis mengarahkan ke dashboard sesuai peran.</p>
                    </div>

                    <form onsubmit="handleLoginSubmit(event)" class="space-y-3 sm:space-y-4 text-xs">
                        <div>
                            <label id="label-field-id" for="input-username" class="block font-bold text-slate-700 mb-1">NISN / NIP</label>
                            <input type="text" id="input-username" name="nisn_nip" required autocomplete="username" placeholder="Masukkan NISN atau NIP" class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-semibold text-slate-800">
                        </div>

                        <div>
                            <label for="input-password" class="block font-bold text-slate-700 mb-1">Password</label>
                            <input type="password" id="input-password" name="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 font-semibold text-slate-800">
                        </div>

                        <div id="login-error-alert" class="hidden p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-semibold text-[11px]"></div>

                        <div class="text-right">
                            <a href="#" onclick="showToast('info', 'Reset Password', 'Silakan hubungi Guru Piket atau Administrator sekolah.'); return false;" class="text-[11px] font-semibold text-blue-600 hover:underline">
                                Lupa password?
                            </a>
                        </div>

                        <button type="submit" id="btn-submit-login" class="w-full py-2.5 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/25 transition-all text-xs flex items-center justify-center space-x-2">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            <span>Login</span>
                        </button>
                    </form>

                    <details class="mt-3.5 pt-2.5 border-t border-slate-200/80 text-[10px] text-slate-500">
                        <summary class="font-bold text-slate-600 cursor-pointer select-none">Lihat Akun Uji Coba (Password: <code class="px-1 py-0.5 bg-slate-200/70 rounded text-slate-700">123456</code>)</summary>
                        <div class="grid grid-cols-2 gap-1 mt-1.5">
                            <span>• Siswa: <b>0076543210</b></span>
                            <span>• Guru Piket: <b>19850115201001</b></span>
                            <span>• Satpam: <b>19880410201501</b></span>
                            <span>• Admin: <b>19790101200501</b></span>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>


    <!-- ================================================================= -->
    <!-- 2. DASHBOARD MAIN APP                                             -->
    <!-- ================================================================= -->
    <div id="view-dashboard" class="hidden min-h-screen flex flex-col md:flex-row">

        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden md:hidden"></div>

        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-[#1e2530] text-slate-300 flex flex-col justify-between transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out shrink-0 min-h-screen border-r border-slate-800/50 shadow-xl md:shadow-none">
            <div>
                <div class="p-6 text-center border-b border-slate-800/80 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-slate-800 border-2 border-slate-700/80 flex items-center justify-center text-white mb-3 shadow-inner">
                        <i data-lucide="graduation-cap" class="w-8 h-8 text-blue-400"></i>
                    </div>
                    <h2 class="font-extrabold text-lg text-white tracking-wider">IZINKU</h2>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5 leading-snug">Platform Perizinan Keluar Masuk Siswa</p>
                </div>

                <!-- SIDEBAR MENU: SISWA ONLY -->
                <nav id="sidebar-siswa" class="p-4 space-y-1.5 font-medium text-sm hidden">
                    <a href="/siswa/dashboard" onclick="switchTab('siswa-dashboard', event)" id="nav-siswa-dashboard" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-600/25 transition-all">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/siswa/ajukan" onclick="switchTab('siswa-ajukan', event)" id="nav-siswa-ajukan" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        <span>Ajukan Izin</span>
                    </a>
                    <a href="/siswa/riwayat" onclick="switchTab('siswa-riwayat', event)" id="nav-siswa-riwayat" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="history" class="w-5 h-5"></i>
                        <span>Riwayat Izin</span>
                    </a>
                    <a href="/siswa/profil" onclick="switchTab('siswa-profil', event)" id="nav-siswa-profil" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="user" class="w-5 h-5"></i>
                        <span>Profil</span>
                    </a>
                </nav>

                <!-- SIDEBAR MENU: GURU PIKET ONLY -->
                <nav id="sidebar-guru" class="p-4 space-y-1.5 font-medium text-sm hidden">
                    <a href="/guru/dashboard" onclick="switchTab('guru-dashboard', event)" id="nav-guru-dashboard" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-600/25 transition-all">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Persetujuan Izin</span>
                    </a>
                    <a href="/guru/aktif" onclick="switchTab('guru-aktif', event)" id="nav-guru-aktif" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="person-standing" class="w-5 h-5"></i>
                        <span>Siswa Di Luar</span>
                    </a>
                    <a href="/guru/riwayat" onclick="switchTab('guru-riwayat', event)" id="nav-guru-riwayat" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="history" class="w-5 h-5"></i>
                        <span>Riwayat &amp; Bypass</span>
                    </a>
                    <a href="/guru/laporan" onclick="switchTab('guru-laporan', event)" id="nav-guru-laporan" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="calendar" class="w-5 h-5"></i>
                        <span>Kalender Laporan</span>
                    </a>
                </nav>

                <!-- SIDEBAR MENU: SATPAM GERBANG ONLY -->
                <nav id="sidebar-satpam" class="p-4 space-y-1.5 font-medium text-sm hidden">
                    <a href="/satpam/aktif" onclick="switchTab('satpam-aktif', event)" id="nav-satpam-aktif" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-600/25 transition-all">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                        <span>Pos Gerbang</span>
                    </a>
                    <a href="/satpam/riwayat" onclick="switchTab('satpam-riwayat', event)" id="nav-satpam-riwayat" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="clipboard-check" class="w-5 h-5"></i>
                        <span>Riwayat Kepulangan</span>
                    </a>
                </nav>

                <!-- SIDEBAR MENU: ADMIN ONLY -->
                <nav id="sidebar-admin" class="p-4 space-y-1.5 font-medium text-sm hidden">
                    <a href="/admin/dashboard" onclick="switchTab('admin-dashboard', event)" id="nav-admin-dashboard" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-600/25 transition-all">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/admin/siswa" onclick="switchTab('admin-siswa', event)" id="nav-admin-siswa" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Kelola Siswa</span>
                    </a>
                    <a href="/admin/guru" onclick="switchTab('admin-guru', event)" id="nav-admin-guru" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                        <span>Kelola User &amp; Petugas</span>
                    </a>
                    <a href="/admin/kelas" onclick="switchTab('admin-kelas', event)" id="nav-admin-kelas" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="school" class="w-5 h-5"></i>
                        <span>Kelola Kelas</span>
                    </a>
                    <a href="/admin/laporan" onclick="switchTab('admin-laporan', event)" id="nav-admin-laporan" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                        <span>Rekap Laporan</span>
                    </a>
                    <a href="/admin/pengaturan" onclick="switchTab('admin-pengaturan', event)" id="nav-admin-pengaturan" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all">
                        <i data-lucide="settings" class="w-5 h-5"></i>
                        <span>Pengaturan</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header Navbar -->
            <header class="bg-white border-b border-slate-200 px-3.5 py-2.5 sm:px-6 sm:py-3.5 flex items-center justify-between gap-2 shadow-sm sticky top-0 z-30">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg bg-slate-100 text-slate-600 shrink-0">
                        <i data-lucide="menu" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </button>
                    <h1 class="text-xs sm:text-sm md:text-base font-extrabold text-blue-900 tracking-tight uppercase truncate">
                        <span class="sm:hidden">IZINKU • SMKN 1</span>
                        <span class="hidden sm:inline">IZINKU - PLATFORM PERIZINAN KELUAR MASUK SISWA</span>
                    </h1>
                </div>

                <div class="flex items-center space-x-1.5 sm:space-x-3 shrink-0">

                    <!-- THEME TOGGLE BUTTON (Terang / Gelap) -->
                    <button id="btn-theme-toggle" onclick="toggleTheme()" class="p-2 text-slate-500 hover:text-slate-700 rounded-full hover:bg-slate-100 transition-all focus:outline-none" title="Ubah Tema (Terang / Gelap)">
                        <i id="theme-toggle-icon" data-lucide="moon" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </button>

                    <!-- NOTIFICATION BELL CONTAINER -->
                    <div class="relative">
                        <button id="btn-notification-bell" onclick="toggleNotificationDropdown(event)" class="relative p-2 text-slate-500 hover:text-slate-700 rounded-full hover:bg-slate-100 transition-all focus:outline-none" title="Notifikasi">
                            <i data-lucide="bell" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                            <span id="notif-badge-dot" class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white animate-pulse"></span>
                        </button>

                        <!-- NOTIFICATION DROPDOWN POPOVER -->
                        <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-88 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <h3 class="font-extrabold text-sm text-slate-800">Notifikasi Status Izin</h3>
                                    <span id="notif-count-badge" class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full">1 Baru</span>
                                </div>
                                <button onclick="markAllNotificationsRead()" class="text-[11px] font-bold text-blue-600 hover:underline">
                                    Tandai dibaca
                                </button>
                            </div>

                            <div id="notif-list-container" class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                <div class="p-3.5 hover:bg-slate-50/80 transition-colors flex items-start space-x-3 cursor-pointer text-xs" onclick="switchTab(getDefaultDashboardTab(loggedUserRole))">
                                    <div id="notif-icon-bg" class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                                        <i data-lucide="clock" class="w-5 h-5"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-0.5">
                                            <span id="notif-item-title" class="font-extrabold text-slate-800">Pengajuan Izin PENDING</span>
                                            <span id="notif-item-time" class="text-[10px] text-slate-400 font-medium">Baru saja</span>
                                        </div>
                                        <p id="notif-item-desc" class="text-slate-500 leading-snug">Pengajuan izin keluar Anda sedang menunggu persetujuan guru piket.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-2.5 border-t border-slate-100 text-center bg-slate-50/50">
                                <span id="notif-footer-sub" class="text-[10px] font-semibold text-slate-400">Notifikasi khusus status akun Anda</span>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown (Logout di bawah profil Siswa / Guru / Satpam / Admin) -->
                    <div class="relative" id="profile-dropdown-container">
                        <button type="button" id="btn-profile-menu" onclick="toggleProfileDropdown(event)" class="flex items-center space-x-2 p-1 sm:p-1.5 sm:pr-3 rounded-full bg-slate-50 hover:bg-slate-100 border border-slate-200 transition-all focus:outline-none" title="Menu Profil & Logout">
                            <div id="user-avatar-badge" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-[11px] sm:text-xs shadow">
                                AS
                            </div>
                            <div class="hidden sm:block text-left">
                                <div id="logged-user-name" class="text-xs font-bold text-slate-800 leading-tight">Andi Saputra</div>
                                <div id="logged-user-role" class="text-[10px] text-slate-400 font-medium">Siswa</div>
                            </div>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden sm:block"></i>
                        </button>

                        <div id="profile-dropdown" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-50 overflow-hidden modal-pop-animate">
                            <div class="px-4 py-3 border-b border-slate-100">
                                <div id="profile-dropdown-name" class="text-xs font-extrabold text-slate-800 truncate">-</div>
                                <div id="profile-dropdown-meta" class="text-[11px] font-medium text-slate-400 truncate mt-0.5">-</div>
                            </div>

                            <div class="p-1.5 space-y-1">
                                <button type="button" id="profile-dropdown-siswa-btn" onclick="closeProfileDropdown(); switchTab('siswa-profil')" class="hidden w-full flex items-center space-x-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors text-left">
                                    <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                                    <span>Lihat Profil Saya</span>
                                </button>
                                <button type="button" onclick="closeProfileDropdown(); handleLogout()" class="w-full flex items-center space-x-2.5 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors text-left">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>Logout / Keluar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Main Workspace -->
            <main class="flex-1 p-3.5 sm:p-5 md:p-8 overflow-y-auto print-area">

                <!-- ------------------------------------------------------------- -->
                <!-- A. DASHBOARD VIEW: SISWA ONLY                                 -->
                <!-- ------------------------------------------------------------- -->
                <div id="tab-siswa-dashboard" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg sm:text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight flex items-center gap-1.5">
                                <span id="siswa-welcome-name">Selamat Datang</span>
                                <span class="inline-block">👋</span>
                            </h2>
                            <p id="siswa-welcome-meta" class="text-xs sm:text-sm font-semibold text-slate-400 mt-0.5">-</p>
                        </div>
                        <button id="btn-ajukan-baru-dashboard" onclick="handleKlikAjukanIzin()" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-600/25 text-xs font-bold transition-all">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span id="btn-ajukan-text">+ Ajukan Izin Baru</span>
                        </button>
                    </div>

                    <!-- ACTIVE PERMIT NOTICE BANNER (Siswa Dashboard) -->
                    <div id="siswa-active-permit-banner" class="hidden p-3.5 sm:p-4 rounded-2xl border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs transition-all shadow-sm">
                        <div class="flex items-start space-x-3">
                            <div id="banner-icon-bg" class="p-2 rounded-xl shrink-0 mt-0.5">
                                <i id="banner-icon" data-lucide="info" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 id="banner-title" class="font-extrabold text-xs sm:text-sm mb-0.5"></h4>
                                <p id="banner-desc" class="text-[11px] sm:text-xs font-medium leading-relaxed"></p>
                            </div>
                        </div>
                        <div id="banner-action-area" class="shrink-0 self-end sm:self-auto"></div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                        <div class="col-span-2 md:col-span-1 bg-white rounded-xl p-3.5 sm:p-5 border border-slate-200/90 shadow-sm flex md:block items-center justify-between gap-3">
                            <div>
                                <div class="text-[10px] sm:text-xs font-bold text-slate-400 tracking-wider uppercase mb-1 sm:mb-2">STATUS IZIN SAAT INI</div>
                                <div class="mb-1 sm:mb-2">
                                    <span id="siswa-status-badge" class="inline-block px-2.5 py-0.5 sm:px-3 sm:py-1 text-[11px] sm:text-xs font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200">
                                        PENDING
                                    </span>
                                </div>
                                <p id="siswa-status-subtext" class="text-[11px] sm:text-xs text-slate-500 font-medium md:mb-3">Menunggu persetujuan guru piket</p>
                            </div>
                            <a href="#" onclick="openCurrentDetailSiswa()" class="inline-flex items-center text-[11px] sm:text-xs font-bold text-blue-600 hover:underline shrink-0">
                                <span>Detail</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5 ml-1"></i>
                            </a>
                        </div>

                        <div class="bg-white rounded-xl p-3.5 sm:p-5 border border-slate-200/90 shadow-sm">
                            <div class="flex items-center space-x-1.5 text-[10px] sm:text-xs font-bold text-slate-400 tracking-wider uppercase mb-1 sm:mb-2">
                                <i data-lucide="clock" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-500"></i>
                                <span>JAM KELUAR</span>
                            </div>
                            <div id="siswa-jam-keluar-card" class="text-xl sm:text-3xl font-extrabold text-slate-800 tracking-tight mb-0.5 sm:mb-1">-</div>
                            <div id="siswa-tanggal-card" class="text-[11px] sm:text-xs text-slate-400 font-medium">-</div>
                        </div>

                        <div class="bg-white rounded-xl p-3.5 sm:p-5 border border-slate-200/90 shadow-sm">
                            <div class="flex items-center space-x-1.5 text-[10px] sm:text-xs font-bold text-slate-400 tracking-wider uppercase mb-1 sm:mb-2">
                                <i data-lucide="history" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-amber-500"></i>
                                <span>EST. KEMBALI</span>
                            </div>
                            <div id="siswa-jam-kembali-card" class="text-xl sm:text-3xl font-extrabold text-slate-800 tracking-tight mb-0.5 sm:mb-1">-</div>
                            <div class="text-[11px] sm:text-xs text-slate-400 font-medium">Batas kembali</div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="p-3.5 sm:p-5 flex items-center justify-between border-b border-slate-100">
                            <h3 class="text-sm sm:text-base font-bold text-slate-800">Riwayat Izin Terakhir</h3>
                            <a href="#" onclick="switchTab('siswa-riwayat', event)" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                        </div>
                        <div id="siswa-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Alasan</th>
                                        <th class="py-3.5 px-5">Keluar</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                        <th class="py-3.5 px-5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="siswa-table-body" class="divide-y divide-slate-100 text-slate-700 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- SISWA SUB-PAGE 2: FORM AJUKAN IZIN KELUAR -->
                <div id="tab-siswa-ajukan" class="tab-content hidden space-y-6">
                    <div class="space-y-3">
                        <button onclick="switchTab('siswa-dashboard')" class="inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                            <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i>
                            <span>Kembali</span>
                        </button>
                        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Ajukan Izin Keluar</h2>
                    </div>

                    <!-- BLOCKED STATE ALERT (Tampil jika siswa masih memiliki izin PENDING atau DISETUJUI) -->
                    <div id="container-ajukan-blocked" class="hidden bg-white rounded-2xl border border-slate-200/90 p-6 md:p-8 shadow-sm space-y-6">
                        <div class="flex items-start space-x-4">
                            <div id="blocked-icon-box" class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                                <i data-lucide="shield-alert" class="w-6 h-6"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Pengajuan Izin Baru Dinonaktifkan</h3>
                                    <span id="blocked-status-badge" class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                        PENDING
                                    </span>
                                </div>
                                <p id="blocked-message-desc" class="text-xs text-slate-600 font-medium leading-relaxed">
                                    Anda masih memiliki pengajuan izin keluar yang belum selesai. Untuk mencegah penumpukan antrean dan penyalahgunaan izin ganda, Anda tidak dapat mengajukan izin baru.
                                </p>
                            </div>
                        </div>

                        <!-- Active permit info box -->
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-xs space-y-3">
                            <div class="font-bold text-slate-700 flex items-center justify-between border-b border-slate-200/60 pb-2">
                                <span>Detail Izin yang Sedang Berjalan:</span>
                                <span id="blocked-permit-date" class="text-slate-500 font-medium">16 Juni 2025</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <span class="text-slate-400 block text-[11px]">Alasan / Keperluan:</span>
                                    <span id="blocked-permit-alasan" class="font-bold text-slate-800">Keperluan Keluarga</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[11px]">Waktu Izin:</span>
                                    <span id="blocked-permit-jam" class="font-bold text-slate-800">10:15 - 12:00 WIB</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action buttons according to status -->
                        <div id="blocked-action-container" class="flex flex-col sm:flex-row flex-wrap items-center gap-3 pt-2">
                            <div id="info-blocked-konfirmasi" class="hidden w-full sm:w-auto px-4 py-2.5 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl font-semibold text-xs flex items-center space-x-2">
                                <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-blue-600"></i>
                                <span>Saat tiba kembali di sekolah, silakan lapor ke <b>Guru Piket</b> atau <b>Satpam Gerbang</b> untuk konfirmasi kepulangan.</span>
                            </div>
                            <button id="btn-blocked-lapor-gerbang" type="button" onclick="openLaporGerbangModal()" class="hidden w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-md shadow-blue-600/20 transition-all flex items-center justify-center space-x-1.5">
                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                                <span>Hubungi Guru / Satpam (Di Depan Gerbang)</span>
                            </button>
                            <button id="btn-blocked-batal" onclick="handleBatalPendingActivePermit()" class="w-full sm:w-auto px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-xs shadow-md shadow-rose-600/20 transition-all flex items-center justify-center space-x-1.5">
                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                                <span>Batalkan Pengajuan Izin Ini</span>
                            </button>
                            <button onclick="switchTab('siswa-dashboard')" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition-colors">
                                Kembali ke Dashboard
                            </button>
                        </div>
                    </div>

                    <!-- OUTSIDE OPERATIONAL HOURS STATE ALERT (Tampil jika di luar jam 07:00 - 15:30 WIB) -->
                    <div id="container-ajukan-outside-hours" class="hidden bg-white rounded-2xl border border-rose-200 p-6 md:p-8 shadow-sm space-y-5">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                                <i data-lucide="clock-alert" class="w-6 h-6"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <h3 class="text-lg font-extrabold text-slate-800">Formulir Ditutup (Di Luar Jam Operasional)</h3>
                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200">
                                        07:00 - 15:30 WIB
                                    </span>
                                </div>
                                <p id="outside-hours-desc" class="text-xs text-slate-600 font-medium leading-relaxed">
                                    Akses formulir pengajuan izin keluar siswa hanya dibuka pada jam operasional aktif sekolah pukul 07.00 hingga 15.30 WIB.
                                </p>
                            </div>
                        </div>
                        <div class="pt-2">
                            <button onclick="switchTab('siswa-dashboard')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition-colors">
                                Kembali ke Dashboard
                            </button>
                        </div>
                    </div>

                    <!-- CONTAINER FORM (Hanya tampil jika TIDAK ada izin aktif & dalam jam operasional 07:00 - 15:30 WIB) -->
                    <div id="container-form-ajukan" class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-6 md:p-8 shadow-sm">
                        <div class="mb-4 p-3 rounded-xl bg-blue-50/70 border border-blue-200/70 text-[11px] text-blue-800 font-semibold flex items-center space-x-2">
                            <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0"></i>
                            <span>Jam operasional: <b>07:00 - 15:30 WIB</b>. Jam kembali wajib lebih lambat dari jam keluar.</span>
                        </div>

                        <form onsubmit="handleFormKirimPermohonan(event)" class="space-y-3.5 sm:space-y-5 text-xs">
                            <div class="grid grid-cols-2 gap-3 sm:gap-5">
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Nama</label>
                                    <input type="text" id="form-nama-siswa" value="" readonly class="w-full p-2.5 sm:p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-semibold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Kelas</label>
                                    <input type="text" id="form-kelas-siswa" value="" readonly class="w-full p-2.5 sm:p-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-semibold focus:outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-5">
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block font-medium text-slate-600 mb-1">Tanggal</label>
                                    <input type="date" id="form-tanggal" required class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Jam Keluar</label>
                                    <input type="time" id="form-jam-keluar" min="07:00" max="15:30" required class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                </div>
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Est. Kembali</label>
                                    <input type="time" id="form-jam-kembali" min="07:01" max="16:00" required class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-5">
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Alasan / Keperluan</label>
                                    <div class="relative">
                                        <select id="form-alasan-select" required class="w-full p-2.5 sm:p-3 pr-10 bg-white border border-slate-200 rounded-xl text-slate-800 font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 appearance-none">
                                            <option value="Keperluan Keluarga">Keperluan Keluarga</option>
                                            <option value="Keperluan Berobat">Keperluan Berobat</option>
                                            <option value="Keperluan Pribadi">Keperluan Pribadi</option>
                                            <option value="Mengantar Orang Tua">Mengantar Orang Tua</option>
                                            <option value="Tugas / Lomba Sekolah">Tugas / Lomba Sekolah</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 top-3 pointer-events-none"></i>
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-medium text-slate-600 mb-1">Keterangan (Opsional)</label>
                                    <input type="text" id="form-keterangan" value="Ada keperluan mendesak di luar sekolah." class="w-full p-2.5 sm:p-3 bg-white border border-slate-200 rounded-xl text-slate-800 font-medium focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                                </div>
                            </div>

                            <div class="pt-2 sm:pt-4 flex justify-end space-x-2.5 sm:space-x-3">
                                <button type="button" onclick="switchTab('siswa-dashboard')" class="px-4 sm:px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-semibold transition-colors">
                                    Batal
                                </button>
                                <button type="submit" class="px-5 sm:px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-600/20 transition-all">
                                    Kirim Permohonan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div id="tab-siswa-riwayat" class="tab-content hidden space-y-4 md:space-y-6">
                    <div>
                        <h2 class="text-lg sm:text-2xl font-bold text-slate-800">Riwayat Perizinan Lengkap</h2>
                        <p class="text-xs text-slate-500">Daftar riwayat perizinan keluar siswa (urut terbaru ke terlama)</p>
                    </div>
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div id="siswa-riwayat-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Alasan</th>
                                        <th class="py-3.5 px-5">Keluar</th>
                                        <th class="py-3.5 px-5">Kembali</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="siswa-riwayat-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-siswa-profil" class="tab-content hidden space-y-6">
                    <div class="max-w-md bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4 mx-auto">
                        <div class="flex items-center space-x-4 border-b border-slate-100 pb-4">
                            <div id="profil-avatar" class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center font-extrabold text-xl shadow-md">
                                -
                            </div>
                            <div>
                                <h2 id="profil-nama" class="text-lg font-bold text-slate-800">-</h2>
                                <p id="profil-meta" class="text-xs text-slate-400 font-medium">Siswa Aktif</p>
                            </div>
                        </div>
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400">NISN:</span>
                                <span id="profil-nisn" class="font-bold text-slate-700">-</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-400">Kelas:</span>
                                <span id="profil-kelas" class="font-bold text-slate-700">-</span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-100">
                            <button type="button" onclick="handleLogout()" class="w-full py-2.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold rounded-xl text-xs transition-all flex items-center justify-center space-x-2">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Logout / Keluar dari Sistem</span>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- ------------------------------------------------------------- -->
                <!-- B. DASHBOARD VIEW: GURU PIKET ONLY                            -->
                <!-- ------------------------------------------------------------- -->
                <div id="tab-guru-dashboard" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-800">Panel Persetujuan Guru Piket</h2>
                            <p class="text-xs text-slate-500 font-medium">Verifikasi dan setujui permohonan izin keluar siswa hari ini.</p>
                        </div>
                        <span id="guru-pending-badge-count" class="px-3 py-1.5 bg-amber-100 text-amber-700 border border-amber-200 rounded-xl text-xs font-extrabold self-start sm:self-auto shadow-sm">
                            0 Permohonan Menunggu
                        </span>
                    </div>

                    <div id="guru-gerbang-alert-banner-dash" class="hidden space-y-2.5"></div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="guru-pending-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Alasan</th>
                                        <th class="py-3.5 px-5">Jam Keluar</th>
                                        <th class="py-3.5 px-5 text-center">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody id="guru-pending-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-guru-aktif" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-800">Siswa Sedang Di Luar Sekolah</h2>
                            <p class="text-xs text-slate-500 font-medium">Daftar siswa berstatus DISETUJUI. Kartu/baris merah menandakan melewati batas perkiraan jam kembali (TERLAMBAT).</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                            <span id="guru-terlambat-badge-count" class="hidden px-3 py-1.5 bg-rose-600 text-white rounded-xl text-xs font-extrabold shadow-sm animate-pulse">
                                0 Terlambat
                            </span>
                            <span id="guru-aktif-badge-count" class="px-3 py-1.5 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-extrabold shadow-sm">
                                0 Siswa Di Luar
                            </span>
                        </div>
                    </div>

                    <div id="guru-gerbang-alert-banner-aktif" class="hidden space-y-2.5"></div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="guru-aktif-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Alasan</th>
                                        <th class="py-3.5 px-5">Jam Keluar</th>
                                        <th class="py-3.5 px-5">Perkiraan Kembali</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                        <th class="py-3.5 px-5 text-center">Konfirmasi Tiba</th>
                                    </tr>
                                </thead>
                                <tbody id="guru-aktif-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- GURU PIKET: RIWAYAT PERSETUJUAN, PENOLAKAN & BYPASS -->
                <div id="tab-guru-riwayat" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-800">Riwayat Persetujuan, Penolakan &amp; Bypass</h2>
                            <p class="text-xs text-slate-500 font-medium">Jejak lengkap izin yang disetujui, ditolak, diselesaikan normal, maupun melalui Bypass Manual / Otomatis 16:00.</p>
                        </div>
                        <span id="guru-riwayat-count-badge" class="px-3 py-1.5 bg-slate-100 text-slate-700 border border-slate-200 rounded-xl text-xs font-extrabold self-start sm:self-auto">
                            0 Data
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <button type="button" onclick="setGuruRiwayatFilter('ALL')" id="chip-guru-riwayat-ALL" class="guru-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-blue-600 text-white shadow-sm">Semua</button>
                        <button type="button" onclick="setGuruRiwayatFilter('DISETUJUI')" id="chip-guru-riwayat-DISETUJUI" class="guru-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Disetujui</button>
                        <button type="button" onclick="setGuruRiwayatFilter('DITOLAK')" id="chip-guru-riwayat-DITOLAK" class="guru-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Ditolak</button>
                        <button type="button" onclick="setGuruRiwayatFilter('SELESAI')" id="chip-guru-riwayat-SELESAI" class="guru-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Selesai</button>
                        <button type="button" onclick="setGuruRiwayatFilter('BYPASS')" id="chip-guru-riwayat-BYPASS" class="guru-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Bypass</button>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="guru-riwayat-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Alasan &amp; Waktu</th>
                                        <th class="py-3.5 px-5">Guru Piket</th>
                                        <th class="py-3.5 px-5">Konfirmasi / Bypass</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="guru-riwayat-table-body" class="divide-y divide-slate-100 font-medium"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-guru-laporan" class="tab-content hidden space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-extrabold text-slate-800">Kalender Rekapitulasi Izin Siswa</h2>
                            <p class="text-xs text-slate-500 font-medium">Klik tanggal pada kalender untuk melihat seluruh siswa yang izin pada hari tersebut.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 no-print">
                            <div class="flex items-center bg-slate-200/80 p-1 rounded-xl text-xs font-bold">
                                <button id="btn-view-calendar" onclick="setLaporanViewMode('calendar')" class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-sm transition-all flex items-center space-x-1.5">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    <span>Kalender</span>
                                </button>
                                <button id="btn-view-table" onclick="setLaporanViewMode('table')" class="px-2.5 sm:px-3 py-1.5 rounded-lg text-slate-600 transition-all flex items-center space-x-1.5">
                                    <i data-lucide="table" class="w-3.5 h-3.5"></i>
                                    <span>Tabel</span>
                                </button>
                            </div>

                            <button onclick="window.print()" class="px-3 sm:px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold flex items-center space-x-1.5 shadow-sm transition-all">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                                <span>Cetak</span>
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-slate-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL IZIN</div>
                            <div id="rekap-stat-total" class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">0</div>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-slate-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-emerald-600 uppercase tracking-wider">DISETUJUI</div>
                            <div id="rekap-stat-disetujui" class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-1">0</div>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-slate-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-rose-600 uppercase tracking-wider">DITOLAK</div>
                            <div id="rekap-stat-ditolak" class="text-xl sm:text-2xl font-extrabold text-rose-700 mt-1">0</div>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-slate-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-blue-600 uppercase tracking-wider">SUDAH KEMBALI</div>
                            <div id="rekap-stat-selesai" class="text-xl sm:text-2xl font-extrabold text-blue-700 mt-1">0</div>
                        </div>
                    </div>

                    <div id="container-laporan-calendar" class="space-y-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center space-x-3">
                                <button onclick="changeCalendarMonth(-1)" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">
                                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                                </button>
                                <h3 id="calendar-month-year-title" class="text-base sm:text-lg font-extrabold text-slate-800 min-w-44 text-center">
                                    Juni 2025
                                </h3>
                                <button onclick="changeCalendarMonth(1)" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">
                                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <div class="flex items-center space-x-2 text-xs">
                                <select id="calendar-select-month" onchange="onCalendarSelectChange()" class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700">
                                    <option value="0">Januari</option>
                                    <option value="1">Februari</option>
                                    <option value="2">Maret</option>
                                    <option value="3">April</option>
                                    <option value="4">Mei</option>
                                    <option value="5" selected>Juni</option>
                                    <option value="6">Juli</option>
                                    <option value="7">Agustus</option>
                                    <option value="8">September</option>
                                    <option value="9">Oktober</option>
                                    <option value="10">November</option>
                                    <option value="11">Desember</option>
                                </select>
                                <select id="calendar-select-year" onchange="onCalendarSelectChange()" class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-700">
                                    <option value="2025">2025</option>
                                    <option value="2026" selected>2026</option>
                                    <option value="2027">2027</option>
                                </select>
                                <button onclick="jumpToCalendarToday()" class="px-3 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full inline-block" style="background-color: #ffffff !important;"></span>
                                    <span>Hari Ini</span>
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden p-2.5 sm:p-4">
                            <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-2 text-center text-[10px] sm:text-xs font-bold text-slate-400 border-b border-slate-100 pb-2">
                                <div class="text-rose-500"><span class="sm:hidden">Min</span><span class="hidden sm:inline">Minggu</span></div>
                                <div><span class="sm:hidden">Sen</span><span class="hidden sm:inline">Senin</span></div>
                                <div><span class="sm:hidden">Sel</span><span class="hidden sm:inline">Selasa</span></div>
                                <div><span class="sm:hidden">Rab</span><span class="hidden sm:inline">Rabu</span></div>
                                <div><span class="sm:hidden">Kam</span><span class="hidden sm:inline">Kamis</span></div>
                                <div><span class="sm:hidden">Jum</span><span class="hidden sm:inline">Jumat</span></div>
                                <div class="text-blue-500"><span class="sm:hidden">Sab</span><span class="hidden sm:inline">Sabtu</span></div>
                            </div>

                            <div id="calendar-grid-cells" class="grid grid-cols-7 gap-1 sm:gap-2 min-h-[260px] sm:min-h-[360px]">
                            </div>
                        </div>
                    </div>

                    <div id="container-laporan-table" class="hidden space-y-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                            <div class="p-3.5 sm:p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                                <span class="text-xs font-bold text-slate-700">Rekapitulasi Izin Siswa</span>
                                <span id="laporan-row-count-badge" class="text-[11px] sm:text-xs text-slate-400 font-medium">Menampilkan Data</span>
                            </div>
                            <div id="laporan-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-left text-xs border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                            <th class="py-3.5 px-5 w-12 text-center">No</th>
                                            <th class="py-3.5 px-5">Tanggal</th>
                                            <th class="py-3.5 px-5">Nama Siswa</th>
                                            <th class="py-3.5 px-5">Kelas</th>
                                            <th class="py-3.5 px-5">Alasan / Keperluan</th>
                                            <th class="py-3.5 px-5">Jam Keluar</th>
                                            <th class="py-3.5 px-5">Jam Kembali</th>
                                            <th class="py-3.5 px-5 text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="laporan-table-body" class="divide-y divide-slate-100 font-medium">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- SATPAM GERBANG VIEW TABS -->
                <div id="tab-satpam-aktif" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-extrabold text-slate-800">Pos Satpam Gerbang — Siswa Di Luar</h2>
                            <p class="text-xs text-slate-500 font-medium">Konfirmasi kepulangan siswa di gerbang sekolah atau gunakan fitur Bypass Manual jika diperlukan.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                            <span id="satpam-terlambat-badge-count" class="hidden px-3 py-1.5 bg-rose-600 text-white rounded-xl text-xs font-extrabold shadow-sm animate-pulse">
                                0 Terlambat
                            </span>
                            <span id="satpam-aktif-badge-count" class="px-3 py-1.5 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-extrabold shadow-sm">
                                0 Siswa Di Luar
                            </span>
                        </div>
                    </div>

                    <div id="satpam-gerbang-alert-banner" class="hidden space-y-2.5"></div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="satpam-aktif-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Alasan</th>
                                        <th class="py-3.5 px-5">Jam Keluar</th>
                                        <th class="py-3.5 px-5">Perkiraan Kembali</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                        <th class="py-3.5 px-5 text-center">Aksi Gerbang</th>
                                    </tr>
                                </thead>
                                <tbody id="satpam-aktif-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-satpam-riwayat" class="tab-content hidden space-y-4 md:space-y-6">
                    <div>
                        <h2 class="text-lg sm:text-2xl font-extrabold text-slate-800">Riwayat Konfirmasi Kepulangan</h2>
                        <p class="text-xs text-slate-500 font-medium">Catatan siswa yang telah kembali ke sekolah (termasuk konfirmasi Bypass Manual &amp; Otomatis 16:00).</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <button type="button" onclick="setSatpamRiwayatFilter('ALL')" id="chip-satpam-riwayat-ALL" class="satpam-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-blue-600 text-white shadow-sm">Semua Selesai</button>
                        <button type="button" onclick="setSatpamRiwayatFilter('NORMAL')" id="chip-satpam-riwayat-NORMAL" class="satpam-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Normal</button>
                        <button type="button" onclick="setSatpamRiwayatFilter('BYPASS')" id="chip-satpam-riwayat-BYPASS" class="satpam-riwayat-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Bypass</button>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="satpam-riwayat-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Jam Kembali Aktual</th>
                                        <th class="py-3.5 px-5">Dikonfirmasi Oleh</th>
                                        <th class="py-3.5 px-5">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody id="satpam-riwayat-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ADMIN VIEW TABS -->
                <div id="tab-admin-dashboard" class="tab-content hidden space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-extrabold text-slate-800">Admin Dashboard — Rekap &amp; Monitoring Perizinan</h2>
                            <p class="text-xs text-slate-500 font-medium">Rekapitulasi dan pemantauan seluruh perizinan siswa secara real-time (persetujuan dan konfirmasi gerbang diproses oleh Guru Piket / Satpam).</p>
                        </div>
                        <span id="admin-terlambat-alert-pill" class="hidden px-3.5 py-1.5 bg-rose-600 text-white rounded-xl text-xs font-extrabold shadow-sm animate-pulse">
                            0 Siswa Terlambat
                        </span>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-4">
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-slate-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider">TOTAL IZIN</div>
                            <div id="admin-stat-total" class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-0.5 sm:mt-1">0</div>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-amber-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-amber-600 uppercase tracking-wider">PENDING</div>
                            <div id="admin-stat-pending" class="text-xl sm:text-2xl font-extrabold text-amber-700 mt-0.5 sm:mt-1">0</div>
                        </div>
                        <div class="bg-white rounded-xl p-3 sm:p-4 border border-emerald-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-emerald-600 uppercase tracking-wider">DISETUJUI</div>
                            <div id="admin-stat-disetujui" class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-0.5 sm:mt-1">0</div>
                        </div>
                        <div class="bg-rose-50/70 rounded-xl p-3 sm:p-4 border border-rose-300 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-rose-600 uppercase tracking-wider">TERLAMBAT</div>
                            <div id="admin-stat-terlambat" class="text-xl sm:text-2xl font-extrabold text-rose-700 mt-0.5 sm:mt-1">0</div>
                        </div>
                        <div class="col-span-2 lg:col-span-1 bg-white rounded-xl p-3 sm:p-4 border border-blue-200 shadow-sm">
                            <div class="text-[10px] sm:text-[11px] font-bold text-blue-600 uppercase tracking-wider">SELESAI</div>
                            <div id="admin-stat-selesai" class="text-xl sm:text-2xl font-extrabold text-blue-700 mt-0.5 sm:mt-1">0</div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50">
                            <span class="text-xs font-extrabold text-slate-700">Daftar Pengawasan Perizinan Siswa</span>
                            <div class="flex items-center space-x-2 text-xs">
                                <select id="admin-filter-status" onchange="renderAdminDashboard()" class="p-2 bg-white border border-slate-200 rounded-xl font-bold text-slate-700">
                                    <option value="">Semua Status</option>
                                    <option value="TERLAMBAT">Terlambat Saja</option>
                                    <option value="DISETUJUI">DISETUJUI</option>
                                    <option value="PENDING">PENDING</option>
                                    <option value="SELESAI">SELESAI</option>
                                    <option value="DITOLAK">DITOLAK</option>
                                </select>
                            </div>
                        </div>
                        <div id="admin-monitoring-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Jam Keluar</th>
                                        <th class="py-3.5 px-5">Batas Kembali</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                        <th class="py-3.5 px-5 text-center">Detail</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-monitoring-table-body" class="divide-y divide-slate-100 font-medium">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-admin-siswa" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-bold text-slate-800">Kelola Data Siswa</h2>
                            <p class="text-xs text-slate-500 font-medium">Daftar akun siswa terdaftar berdasarkan NISN.</p>
                        </div>
                        <button type="button" onclick="openTambahUserModal('siswa')" class="self-start sm:self-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 flex items-center space-x-1.5 transition-all">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Tambah Murid Baru</span>
                        </button>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="admin-users-siswa-mobile" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">NISN</th>
                                        <th class="py-3.5 px-5">Nama Lengkap</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Email</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-users-siswa-body" class="divide-y divide-slate-100 font-medium"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-admin-guru" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-bold text-slate-800">Kelola Data User &amp; Petugas</h2>
                            <p class="text-xs text-slate-500 font-medium">Daftar akun Guru Piket, Satpam Gerbang, dan Administrator.</p>
                        </div>
                        <button type="button" onclick="openTambahUserModal('guru')" class="self-start sm:self-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 flex items-center space-x-1.5 transition-all">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Tambah User / Petugas</span>
                        </button>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="admin-users-staff-mobile" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">NIP</th>
                                        <th class="py-3.5 px-5">Nama Petugas</th>
                                        <th class="py-3.5 px-5">Peran</th>
                                        <th class="py-3.5 px-5">Email</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-users-staff-body" class="divide-y divide-slate-100 font-medium"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-admin-kelas" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-bold text-slate-800">Rekap Perizinan per Kelas</h2>
                            <p class="text-xs text-slate-500 font-medium">Pilih tingkatan kelas (10, 11, atau 12) untuk melihat daftar izin siswa dari berbagai jurusan, atau tambahkan kelas baru.</p>
                        </div>
                        <button type="button" onclick="openTambahKelasModal()" class="self-start sm:self-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 flex items-center space-x-1.5 transition-all">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Tambah Kelas</span>
                        </button>
                    </div>
                    <div id="admin-kelas-grid" class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4"></div>

                    <div id="admin-kelas-detail-panel" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h3 id="admin-kelas-detail-title" class="text-sm sm:text-base font-extrabold text-slate-800">Daftar Izin Siswa - Kelas 10</h3>
                                <p id="admin-kelas-detail-subtitle" class="text-xs text-slate-500 font-medium">Menampilkan seluruh izin siswa kelas 10 dari berbagai jurusan.</p>
                            </div>
                            <span id="admin-kelas-detail-count" class="self-start sm:self-auto px-3 py-1 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs">0 Izin</span>
                        </div>
                        <div id="admin-kelas-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Nama Siswa</th>
                                        <th class="py-3.5 px-5">Kelas / Jurusan</th>
                                        <th class="py-3.5 px-5">Alasan &amp; Jam Izin</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                        <th class="py-3.5 px-5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-kelas-table-body" class="divide-y divide-slate-100 font-medium"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div id="tab-admin-laporan" class="tab-content hidden space-y-4 md:space-y-6">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg sm:text-2xl font-bold text-slate-800">Rekap Laporan Admin</h2>
                            <p class="text-xs text-slate-500 font-medium">Seluruh riwayat perizinan termasuk disetujui, ditolak, Bypass Manual, dan keterlambatan.</p>
                        </div>
                        <button onclick="window.print()" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold flex items-center space-x-1.5 shadow-sm no-print shrink-0">
                            <i data-lucide="printer" class="w-4 h-4"></i>
                            <span>Cetak</span>
                        </button>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs no-print">
                        <button type="button" onclick="setAdminLaporanFilter('ALL')" id="chip-admin-laporan-ALL" class="admin-laporan-chip px-3 py-1.5 rounded-xl font-bold bg-blue-600 text-white shadow-sm">Semua</button>
                        <button type="button" onclick="setAdminLaporanFilter('DISETUJUI')" id="chip-admin-laporan-DISETUJUI" class="admin-laporan-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Disetujui</button>
                        <button type="button" onclick="setAdminLaporanFilter('DITOLAK')" id="chip-admin-laporan-DITOLAK" class="admin-laporan-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Ditolak</button>
                        <button type="button" onclick="setAdminLaporanFilter('SELESAI')" id="chip-admin-laporan-SELESAI" class="admin-laporan-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Selesai</button>
                        <button type="button" onclick="setAdminLaporanFilter('BYPASS')" id="chip-admin-laporan-BYPASS" class="admin-laporan-chip px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">Bypass</button>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div id="admin-laporan-mobile-list" class="md:hidden divide-y divide-slate-100"></div>
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-400 font-bold border-b border-slate-200">
                                        <th class="py-3.5 px-5">Tanggal</th>
                                        <th class="py-3.5 px-5">Nama</th>
                                        <th class="py-3.5 px-5">Kelas</th>
                                        <th class="py-3.5 px-5">Jam Izin</th>
                                        <th class="py-3.5 px-5">Jam Kembali Aktual</th>
                                        <th class="py-3.5 px-5">Dikonfirmasi Oleh</th>
                                        <th class="py-3.5 px-5 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="admin-laporan-table-body" class="divide-y divide-slate-100 font-medium"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div id="tab-admin-pengaturan" class="tab-content hidden space-y-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">Pengaturan Sistem</h2>
                        <p class="text-xs text-slate-500 font-medium">Kelola preferensi antarmuka dan konfigurasi tema aplikasi.</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 md:p-8 shadow-sm space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h3 class="text-base font-extrabold text-slate-800">Tema & Tampilan Antarmuka</h3>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Pilih mode tampilan terang atau gelap agar nyaman saat menggunakan sistem.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Option Light -->
                            <div onclick="applyTheme('light')" id="theme-card-light" class="p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-blue-500 bg-blue-50/20">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                                        <i data-lucide="sun" class="w-5 h-5"></i>
                                    </div>
                                    <span id="badge-theme-light" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white">Aktif</span>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-800">Mode Terang (Light)</h4>
                                    <p class="text-xs text-slate-500 font-medium mt-1 leading-snug">Warna latar cerah bersih dengan kontras tinggi, ideal untuk penggunaan siang hari.</p>
                                </div>
                            </div>

                            <!-- Option Dark -->
                            <div onclick="applyTheme('dark')" id="theme-card-dark" class="p-5 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-slate-200 hover:border-slate-300">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                        <i data-lucide="moon" class="w-5 h-5"></i>
                                    </div>
                                    <span id="badge-theme-dark" class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white">Aktif</span>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-800">Mode Gelap (Dark)</h4>
                                    <p class="text-xs text-slate-500 font-medium mt-1 leading-snug">Nuansa gelap elegan yang ramah di mata untuk penggunaan malam hari.</p>
                                </div>
                            </div>

                            <!-- Option System -->
                            <div onclick="applyTheme('system')" id="theme-card-system" class="p-5 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-slate-200 hover:border-slate-300">
                                <div class="flex items-center justify-between">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold">
                                        <i data-lucide="laptop" class="w-5 h-5"></i>
                                    </div>
                                    <span id="badge-theme-system" class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white">Aktif</span>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-sm text-slate-800">Ikuti Sistem (Auto)</h4>
                                    <p class="text-xs text-slate-500 font-medium mt-1 leading-snug">Secara otomatis mengikuti pengaturan mode gelap/terang perangkat OS Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- MODAL: DETAIL SISWA PER TANGGAL DI KALENDER -->
    <div id="modal-calendar-day-detail" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div>
                    <h3 id="modal-cal-date-title" class="text-base font-extrabold text-slate-800">
                        Data Izin Siswa - Tanggal 16 Juni 2025
                    </h3>
                    <p id="modal-cal-date-sub" class="text-xs text-slate-400 font-semibold">Tercatat 5 Siswa Mengajukan Izin</p>
                </div>
                <button onclick="closeCalendarDayModal()" class="p-1 text-slate-400 hover:text-slate-600 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="modal-cal-students-list" class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-between items-center">
                <button onclick="window.print()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold flex items-center space-x-1.5">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak Izin Tanggal Ini</span>
                </button>
                <button onclick="closeCalendarDayModal()" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: Detail View Normal -->
    <div id="modal-detail" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-800">Detail Pengajuan Izin</h3>
                <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-slate-400 font-medium block">Nama Siswa:</span>
                    <span id="detail-nama" class="font-bold text-sm text-slate-800"></span>
                </div>
                <div>
                    <span class="text-slate-400 font-medium block">Kelas:</span>
                    <span id="detail-kelas" class="font-semibold text-slate-700"></span>
                </div>
                <div>
                    <span class="text-slate-400 font-medium block">Alasan:</span>
                    <span id="detail-alasan" class="text-slate-700"></span>
                </div>
                <div>
                    <span class="text-slate-400 font-medium block">Jam Keluar:</span>
                    <span id="detail-jam" class="font-semibold text-slate-700"></span>
                </div>
                <div>
                    <span class="text-slate-400 font-medium block">Status:</span>
                    <span id="detail-status-pill" class="inline-block mt-1 px-2.5 py-1 text-[11px] font-bold rounded-md"></span>
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100 text-right">
                <button onclick="closeDetailModal()" class="px-4 py-2 bg-slate-800 text-white rounded-lg font-semibold">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL: Bypass Manual Konfirmasi Kembali (Guru Piket / Satpam Gerbang / Admin) -->
    <div id="modal-bypass-konfirmasi" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Bypass Manual Konfirmasi Kembali</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Digunakan petugas jika siswa lupa melapor ke gerbang atau sudah dikonfirmasi orang tua.</p>
                </div>
                <button onclick="closeBypassModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form onsubmit="submitBypassKonfirmasi(event)" class="space-y-4 text-xs">
                <input type="hidden" id="bypass-permit-id" value="">

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 space-y-1">
                    <div class="font-bold text-slate-800" id="bypass-student-name">-</div>
                    <div class="text-[11px] text-slate-500" id="bypass-student-meta">-</div>
                </div>

                <div>
                    <label for="bypass-jam-kembali" class="block font-bold text-slate-700 mb-1">Jam Kembali Aktual</label>
                    <input type="time" id="bypass-jam-kembali" required class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                </div>

                <div>
                    <label for="bypass-catatan" class="block font-bold text-slate-700 mb-1">Alasan / Catatan Bypass Manual</label>
                    <textarea id="bypass-catatan" rows="3" required placeholder="Contoh: Siswa langsung pulang bersama orang tua berdasarkan konfirmasi telepon." class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-medium text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"></textarea>
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="closeBypassModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold shadow-sm">Simpan Bypass</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Tambah User Baru (Admin Only) -->
    <div id="modal-tambah-user" onclick="if (event.target === this) closeTambahUserModal()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 modal-pop-animate">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Tambah User / Akun Baru</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Tambahkan murid baru, guru piket, satpam, atau admin.</p>
                </div>
                <button type="button" onclick="closeTambahUserModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form onsubmit="submitTambahUser(event)" class="space-y-3.5 text-xs">
                <div>
                    <label for="add-user-role" class="block font-bold text-slate-700 mb-1">Peran / Role</label>
                    <select id="add-user-role" onchange="syncTambahUserRoleField()" required class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                        <option value="siswa">Siswa / Murid Baru</option>
                        <option value="guru">Guru Piket</option>
                        <option value="satpam">Satpam Gerbang</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div>
                    <label for="add-user-name" class="block font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="add-user-name" required placeholder="Contoh: Rina Kurniawati" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label id="add-user-id-label" for="add-user-nisn-nip" class="block font-bold text-slate-700 mb-1">NISN</label>
                        <input type="text" id="add-user-nisn-nip" required placeholder="Contoh: 0076543299" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                    </div>
                    <div id="add-user-kelas-wrapper">
                        <label for="add-user-kelas" class="block font-bold text-slate-700 mb-1">Kelas</label>
                        <select id="add-user-kelas" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800"></select>
                    </div>
                </div>

                <div>
                    <label for="add-user-email" class="block font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" id="add-user-email" required placeholder="Contoh: rina@smkn1.sch.id" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                </div>

                <div>
                    <label for="add-user-password" class="block font-bold text-slate-700 mb-1">Password Awal</label>
                    <input type="password" id="add-user-password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="closeTambahUserModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold">Batal</button>
                    <button type="submit" id="btn-submit-tambah-user" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-sm">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Tambah Kelas Baru (Admin Only) -->
    <div id="modal-tambah-kelas" onclick="if (event.target === this) closeTambahKelasModal()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 modal-pop-animate">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Tambah Kelas Baru</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Daftarkan kelas baru untuk tingkatan 10, 11, atau 12.</p>
                </div>
                <button type="button" onclick="closeTambahKelasModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form onsubmit="submitTambahKelas(event)" class="space-y-3.5 text-xs">
                <div>
                    <label for="add-kelas-tingkat" class="block font-bold text-slate-700 mb-1">Tingkat Kelas</label>
                    <select id="add-kelas-tingkat" onchange="updateTambahKelasPreview()" required class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                        <option value="10">Kelas 10 (Tingkat X)</option>
                        <option value="11">Kelas 11 (Tingkat XI)</option>
                        <option value="12">Kelas 12 (Tingkat XII)</option>
                    </select>
                </div>

                <div>
                    <label for="add-kelas-jurusan" class="block font-bold text-slate-700 mb-1">Nama Jurusan / Rombel</label>
                    <input type="text" id="add-kelas-jurusan" oninput="updateTambahKelasPreview()" required placeholder="Contoh: RPL 1, TKJ 2, TKR, AKL" class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                </div>

                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200/80 text-[11px] text-blue-800 font-semibold">
                    Nama kelas yang akan disimpan: <b id="add-kelas-preview">X ...</b>
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="closeTambahKelasModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold">Batal</button>
                    <button type="submit" id="btn-submit-tambah-kelas" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-sm">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Siswa Lapor Sudah di Depan Gerbang (Hubungi Guru Piket / Satpam) -->
    <div id="modal-lapor-gerbang" onclick="if (event.target === this) closeLaporGerbangModal()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 modal-pop-animate">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Lapor Sudah di Depan Gerbang</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Kirim pemberitahuan ke Guru Piket atau Satpam bahwa Anda sudah kembali dan menunggu gerbang dibuka.</p>
                </div>
                <button type="button" onclick="closeLaporGerbangModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form onsubmit="submitLaporGerbang(event)" class="space-y-3.5 text-xs">
                <input type="hidden" id="lapor-gerbang-permit-id" value="">

                <div>
                    <label for="lapor-gerbang-tujuan" class="block font-bold text-slate-700 mb-1">Hubungi Siapa?</label>
                    <select id="lapor-gerbang-tujuan" required class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-semibold text-slate-800">
                        <option value="keduanya">Guru Piket &amp; Satpam Gerbang (Keduanya)</option>
                        <option value="guru">Guru Piket Saja</option>
                        <option value="satpam">Satpam Gerbang Saja</option>
                    </select>
                </div>

                <div>
                    <label for="lapor-gerbang-pesan" class="block font-bold text-slate-700 mb-1">Pesan Singkat (Opsional)</label>
                    <textarea id="lapor-gerbang-pesan" rows="3" maxlength="300" placeholder="Contoh: Saya sudah tiba di depan gerbang sekolah, mohon bantuannya untuk membukakan gerbang." class="w-full p-2.5 bg-white border border-slate-200 rounded-xl font-medium text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"></textarea>
                </div>

                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200/80 text-[11px] text-blue-800 font-medium leading-relaxed">
                    Pemberitahuan ini akan muncul langsung di dashboard petugas yang dipilih agar mereka tahu Anda sudah kembali di depan gerbang meskipun gerbang belum dibuka.
                </div>

                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="closeLaporGerbangModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold">Batal</button>
                    <button type="submit" id="btn-submit-lapor-gerbang" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-sm flex items-center space-x-1.5">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>Kirim Pemberitahuan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Konfirmasi Logout Modern & Informatif -->
    <div id="modal-logout-confirm" onclick="if (event.target === this) closeLogoutModal()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200/80 text-center space-y-4 modal-pop-animate">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-br from-rose-500 to-amber-500 text-white flex items-center justify-center shadow-lg shadow-rose-500/25">
                <i data-lucide="log-out" class="w-7 h-7"></i>
            </div>

            <div class="space-y-1">
                <h3 class="text-lg font-extrabold text-slate-800 tracking-tight">Keluar dari Sistem?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Sesi login Anda akan diakhiri dan Anda akan dikembalikan ke halaman masuk utama.
                </p>
            </div>

            <!-- Info Akun yang Sedang Aktif -->
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200/80 flex items-center space-x-3 text-left">
                <div id="logout-user-avatar" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-extrabold text-xs shrink-0 shadow-sm">
                    -
                </div>
                <div class="min-w-0 flex-1">
                    <div id="logout-user-name" class="text-xs font-extrabold text-slate-800 truncate">-</div>
                    <div id="logout-user-meta" class="text-[11px] font-semibold text-slate-500 truncate">-</div>
                </div>
            </div>

            <!-- Catatan Konteks Dinamis (Izin aktif / Antrean / Keterlambatan) -->
            <div id="logout-context-note" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-semibold text-left flex items-start space-x-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <span id="logout-context-text">-</span>
            </div>

            <div class="grid grid-cols-2 gap-2.5 pt-1 text-xs">
                <button type="button" onclick="closeLogoutModal()" class="py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition-colors">
                    Tetap Masuk
                </button>
                <button type="button" id="btn-confirm-logout" onclick="confirmLogout()" class="py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-lg shadow-rose-600/25 transition-all flex items-center justify-center space-x-1.5">
                    <i data-lucide="power" class="w-3.5 h-3.5"></i>
                    <span>Ya, Keluar</span>
                </button>
            </div>
        </div>
    </div>


    <!-- ================================================================= -->
    <!-- SCRIPT LOGIC (FORM SUBMIT & REALTIME GURU PIKET SYNC ENGINE)     -->
    <!-- ================================================================= -->
    <script>
        const INITIAL_ROUTE = @json($initialRoute ?? 'landing');
        const TAB_URL_MAP = {
            'siswa-dashboard': '/siswa/dashboard',
            'siswa-ajukan': '/siswa/ajukan',
            'siswa-riwayat': '/siswa/riwayat',
            'siswa-profil': '/siswa/profil',
            'guru-dashboard': '/guru/dashboard',
            'guru-aktif': '/guru/aktif',
            'guru-riwayat': '/guru/riwayat',
            'guru-laporan': '/guru/laporan',
            'satpam-aktif': '/satpam/aktif',
            'satpam-riwayat': '/satpam/riwayat',
            'admin-dashboard': '/admin/dashboard',
            'admin-siswa': '/admin/siswa',
            'admin-guru': '/admin/guru',
            'admin-kelas': '/admin/kelas',
            'admin-laporan': '/admin/laporan',
            'admin-pengaturan': '/admin/pengaturan',
        };
        const PATH_TO_TAB_MAP = Object.fromEntries(
            Object.entries(TAB_URL_MAP).map(([tab, path]) => [path, tab])
        );

        let currentUser = null;
        let loggedUserRole = null;
        let adminUsersList = [];
        let adminKelasList = [];

        function pushUrlState(path, replace = false) {
            if (!path || window.location.pathname === path) return;
            if (replace) {
                window.history.replaceState({ path }, '', path);
            } else {
                window.history.pushState({ path }, '', path);
            }
        }

        function canRoleAccessTab(role, tabId) {
            if (!role || !tabId || !TAB_URL_MAP[tabId]) return false;
            return tabId.startsWith(role + '-');
        }

        function updateLandingCtaState() {
            const navText = document.getElementById('landing-nav-cta-text');
            const heroText = document.getElementById('landing-hero-cta-text');
            const navBtn = document.getElementById('landing-nav-cta');
            const heroBtn = document.getElementById('landing-hero-cta');
            if (currentUser) {
                const targetUrl = TAB_URL_MAP[getDefaultDashboardTab(currentUser.role)] || '/dashboard';
                if (navText) navText.textContent = 'Buka Dashboard';
                if (heroText) heroText.textContent = 'Lanjut ke Dashboard';
                if (navBtn) navBtn.setAttribute('href', targetUrl);
                if (heroBtn) heroBtn.setAttribute('href', targetUrl);
            } else {
                if (navText) navText.textContent = 'Masuk Sistem';
                if (heroText) heroText.textContent = 'Masuk ke Portal Login';
                if (navBtn) navBtn.setAttribute('href', '/login');
                if (heroBtn) heroBtn.setAttribute('href', '/login');
            }
        }

        function navigateToLanding(event) {
            if (event) event.preventDefault();
            showView('landing', true);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function handleLandingPrimaryAction(event) {
            if (event) event.preventDefault();
            if (currentUser) {
                showView('dashboard', false);
                switchTab(getDefaultDashboardTab(currentUser.role));
            } else {
                showView('login', true);
            }
        }

        function getJakartaNowParts() {
            const now = new Date();
            const fmtDate = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Jakarta',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).format(now);
            const fmtTime = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(now);
            return {
                dateStr: fmtDate,
                timeStr: fmtTime,
                year: parseInt(fmtDate.substring(0, 4), 10),
                monthIndex: parseInt(fmtDate.substring(5, 7), 10) - 1,
                day: parseInt(fmtDate.substring(8, 10), 10)
            };
        }

        function isWithinOperationalHours() {
            const { timeStr } = getJakartaNowParts();
            return timeStr >= '07:00' && timeStr <= '15:30';
        }

        function isPermitTerlambat(item) {
            if (!item || item.status !== 'DISETUJUI') return false;
            if (typeof item.isTerlambat === 'boolean') {
                // Tetap lakukan komparasi waktu real-time agar otomatis berubah merah saat jam terlewati
                const { dateStr, timeStr } = getJakartaNowParts();
                if (item.tanggal && item.jamKembali) {
                    if (item.tanggal < dateStr) return true;
                    if (item.tanggal === dateStr && timeStr > item.jamKembali) return true;
                }
                return item.isTerlambat;
            }
            const { dateStr, timeStr } = getJakartaNowParts();
            if (!item.tanggal || !item.jamKembali) return false;
            if (item.tanggal < dateStr) return true;
            return item.tanggal === dateStr && timeStr > item.jamKembali;
        }

        function getNextMinuteTime(timeStr) {
            if (!timeStr || !timeStr.includes(':')) return '07:01';
            const [h, m] = timeStr.split(':').map(n => parseInt(n, 10));
            const total = Math.min(h * 60 + m + 1, 16 * 60);
            const nh = String(Math.floor(total / 60)).padStart(2, '0');
            const nm = String(total % 60).padStart(2, '0');
            return `${nh}:${nm}`;
        }

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        function setCsrfToken(token) {
            if (!token) return;
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) meta.setAttribute('content', token);
        }

        const todayParts = getJakartaNowParts();
        let calCurrentMonth = todayParts.monthIndex;
        let calCurrentYear = todayParts.year;

        let masterArchiveDatabase = [];

        function mapPermitFromApi(item) {
            return {
                id: item.id,
                nama: item.nama,
                nisn: item.nisn || '',
                kelas: item.kelas,
                alasan: item.alasan,
                jamKeluar: item.jam_keluar,
                jamKembali: item.jam_kembali,
                jamKembaliAktual: item.jam_kembali_aktual || '',
                status: item.status,
                tanggal: item.tanggal ? (typeof item.tanggal === 'string' ? item.tanggal.substring(0, 10) : '') : '',
                keterangan: item.keterangan || '',
                guruPiket: item.guru_piket || '',
                isBypass: Boolean(item.is_bypass),
                dikonfirmasiOleh: item.dikonfirmasi_oleh || '',
                catatanBypass: item.catatan_bypass || '',
                isTerlambat: Boolean(item.is_terlambat),
                sudahDiGerbang: Boolean(item.sudah_di_gerbang),
                tujuanLaporGerbang: item.tujuan_lapor_gerbang || '',
                waktuLaporGerbang: item.waktu_lapor_gerbang || '',
                pesanGerbang: item.pesan_gerbang || '',
                createdAt: item.created_at || ''
            };
        }

        function getSortedMasterDatabase() {
            return [...masterArchiveDatabase].sort((a, b) => {
                const createdCmp = (b.createdAt || '').localeCompare(a.createdAt || '');
                if (createdCmp !== 0) return createdCmp;
                const idDiff = Number(b.id || 0) - Number(a.id || 0);
                if (idDiff !== 0) return idDiff;
                if (b.tanggal !== a.tanggal) {
                    return b.tanggal.localeCompare(a.tanggal);
                }
                return b.jamKeluar.localeCompare(a.jamKeluar);
            });
        }

        const monthNamesIndo = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        let guruRiwayatFilter = 'ALL';
        let satpamRiwayatFilter = 'ALL';
        let adminLaporanFilter = 'ALL';
        let selectedAdminKelasTingkat = '10';

        function getTingkatKelas(kelas) {
            const normalized = String(kelas || '').trim().toUpperCase().replace(/^KELAS\s+/i, '');
            if (/^(XII|12)(?=$|[\s\-_/]|[A-Z0-9])/.test(normalized)) return '12';
            if (/^(XI|11)(?=$|[\s\-_/]|[A-Z0-9])/.test(normalized)) return '11';
            if (/^(X|10)(?=$|[\s\-_/]|[A-Z0-9])/.test(normalized)) return '10';
            return null;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function selectAdminKelasTingkat(tingkat) {
            selectedAdminKelasTingkat = tingkat;
            renderAdminKelasSection();
            lucide.createIcons();
        }

        function updateChipGroupStyle(selector, activeId) {
            document.querySelectorAll(selector).forEach(btn => {
                if (btn.id === activeId) {
                    btn.className = btn.className.split(' ')[0] + ' px-3 py-1.5 rounded-xl font-bold bg-blue-600 text-white shadow-sm';
                } else {
                    btn.className = btn.className.split(' ')[0] + ' px-3 py-1.5 rounded-xl font-bold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50';
                }
            });
        }

        function setGuruRiwayatFilter(filter) {
            guruRiwayatFilter = filter;
            updateChipGroupStyle('.guru-riwayat-chip', `chip-guru-riwayat-${filter}`);
            renderGuruRiwayat();
        }

        function setSatpamRiwayatFilter(filter) {
            satpamRiwayatFilter = filter;
            updateChipGroupStyle('.satpam-riwayat-chip', `chip-satpam-riwayat-${filter}`);
            renderSatpamTables();
        }

        function setAdminLaporanFilter(filter) {
            adminLaporanFilter = filter;
            updateChipGroupStyle('.admin-laporan-chip', `chip-admin-laporan-${filter}`);
            renderAdminManagementTables();
        }

        let notifiedGateAlertKeys = new Set();
        let hasInitializedGateAlerts = false;

        function getGateTargetLabel(tujuan) {
            if (tujuan === 'guru') return 'Guru Piket';
            if (tujuan === 'satpam') return 'Satpam Gerbang';
            return 'Guru Piket & Satpam';
        }

        function getGateAlertsForRole(role) {
            if (role !== 'guru' && role !== 'satpam') return [];
            return getSortedMasterDatabase().filter(item =>
                item.status === 'DISETUJUI' &&
                item.sudahDiGerbang &&
                (item.tujuanLaporGerbang === role || item.tujuanLaporGerbang === 'keduanya' || !item.tujuanLaporGerbang)
            );
        }

        function checkIncomingGateAlerts(isPolling = false) {
            if (!currentUser || (currentUser.role !== 'guru' && currentUser.role !== 'satpam')) return;
            const alerts = getGateAlertsForRole(currentUser.role);
            alerts.forEach(item => {
                const key = `${item.id}:${item.waktuLaporGerbang}:${item.tujuanLaporGerbang}`;
                if (!notifiedGateAlertKeys.has(key)) {
                    notifiedGateAlertKeys.add(key);
                    if (isPolling && hasInitializedGateAlerts) {
                        showToast(
                            'info',
                            'Siswa di Depan Gerbang!',
                            `${item.nama} (${item.kelas}) sudah tiba di depan gerbang pukul ${item.waktuLaporGerbang || '-'} WIB dan menunggu gerbang dibuka.`
                        );
                    }
                }
            });
            hasInitializedGateAlerts = true;
        }

        function renderPetugasNotificationBell() {
            if (!currentUser || (currentUser.role !== 'guru' && currentUser.role !== 'satpam')) return;
            const container = document.getElementById('notif-list-container');
            const countBadge = document.getElementById('notif-count-badge');
            const badgeDot = document.getElementById('notif-badge-dot');
            const footerSub = document.getElementById('notif-footer-sub');
            if (!container) return;

            const alerts = getGateAlertsForRole(currentUser.role);
            const targetTab = currentUser.role === 'guru' ? 'guru-aktif' : 'satpam-aktif';

            if (countBadge) countBadge.textContent = `${alerts.length} Baru`;
            if (badgeDot) badgeDot.classList.toggle('hidden', alerts.length === 0);
            if (footerSub) {
                footerSub.textContent = alerts.length > 0
                    ? 'Klik notifikasi untuk membuka daftar siswa & konfirmasi masuk'
                    : 'Belum ada siswa melapor di depan gerbang';
            }

            if (alerts.length === 0) {
                container.innerHTML = `
                    <div class="p-4 text-center text-xs text-slate-400 font-medium">
                        Tidak ada pemberitahuan siswa di depan gerbang saat ini.
                    </div>
                `;
                return;
            }

            container.innerHTML = alerts.map(item => `
                <div class="p-3.5 hover:bg-slate-50/80 transition-colors flex items-start space-x-3 cursor-pointer text-xs" onclick="switchTab('${targetTab}'); toggleNotificationDropdown(event);">
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                        <i data-lucide="megaphone" class="w-4 h-4"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-0.5">
                            <span class="font-extrabold text-slate-800 truncate">${escapeHtml(item.nama)} (${escapeHtml(item.kelas)})</span>
                            <span class="text-[10px] text-blue-600 font-bold shrink-0">${escapeHtml(item.waktuLaporGerbang || '-')} WIB</span>
                        </div>
                        <p class="text-slate-500 leading-snug line-clamp-2">${escapeHtml(item.pesanGerbang || 'Sudah berada di depan gerbang sekolah.')}</p>
                        <div class="text-[10px] text-amber-600 font-bold mt-1">Menunggu gerbang dibuka (${escapeHtml(getGateTargetLabel(item.tujuanLaporGerbang))})</div>
                    </div>
                </div>
            `).join('');
        }

        function renderGateAlertBanners(role) {
            const alerts = getGateAlertsForRole(role);
            const containerIds = role === 'guru'
                ? ['guru-gerbang-alert-banner-dash', 'guru-gerbang-alert-banner-aktif']
                : ['satpam-gerbang-alert-banner'];

            const markup = alerts.length === 0 ? '' : `
                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center space-x-2 text-blue-800">
                            <span class="w-7 h-7 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 animate-pulse">
                                <i data-lucide="megaphone" class="w-4 h-4"></i>
                            </span>
                            <div>
                                <div class="text-xs sm:text-sm font-extrabold">Pemberitahuan Siswa Sudah di Depan Gerbang (${alerts.length})</div>
                                <div class="text-[11px] text-blue-700 font-medium">Siswa berikut sudah kembali namun gerbang belum dibuka / belum dikonfirmasi masuk.</div>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        ${alerts.map(item => `
                            <div class="bg-white rounded-xl p-3 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-extrabold text-slate-800">${escapeHtml(item.nama)}</span>
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[10px]">${escapeHtml(item.kelas)}</span>
                                        <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 font-extrabold text-[10px]">Tiba ${escapeHtml(item.waktuLaporGerbang || '-')} WIB</span>
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px]">Ke: ${escapeHtml(getGateTargetLabel(item.tujuanLaporGerbang))}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-600">${escapeHtml(item.pesanGerbang || 'Siswa sudah berada di depan gerbang sekolah.')}</div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="konfirmasiTibaPetugas(${item.id})" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[11px] font-bold shadow-sm whitespace-nowrap">
                                        Konfirmasi Masuk
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;

            containerIds.forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (alerts.length === 0) {
                    el.classList.add('hidden');
                    el.innerHTML = '';
                } else {
                    el.classList.remove('hidden');
                    el.innerHTML = markup;
                }
            });
        }

        function renderAllRoleViews() {
            if (loggedUserRole === 'siswa') {
                renderSiswaDashboard();
                renderSiswaFormAjukanState();
            } else if (loggedUserRole === 'guru') {
                renderGuruTables();
                renderGuruRiwayat();
                renderCalendarGrid();
                renderLaporanTable();
                renderPetugasNotificationBell();
            } else if (loggedUserRole === 'satpam') {
                renderSatpamTables();
                renderPetugasNotificationBell();
            } else if (loggedUserRole === 'admin') {
                renderAdminDashboard();
                renderAdminManagementTables();
                renderLaporanTable();
            }
        }

        async function fetchPerizinanFromApi(isPolling = false) {
            if (!currentUser) return;
            try {
                const res = await fetch('/api/perizinan', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const result = await res.json();
                    if (result.success && Array.isArray(result.data)) {
                        masterArchiveDatabase = result.data.map(mapPermitFromApi);
                        checkIncomingGateAlerts(isPolling);
                        renderAllRoleViews();
                    }
                } else if (res.status === 401) {
                    currentUser = null;
                    loggedUserRole = null;
                    showView('login');
                }
            } catch (err) {
                console.error('Gagal mengambil data perizinan:', err);
            }
        }

        async function fetchUsersForAdmin() {
            if (!currentUser || currentUser.role !== 'admin') return;
            try {
                const res = await fetch('/api/users', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const result = await res.json();
                    if (result.success && Array.isArray(result.data)) {
                        adminUsersList = result.data;
                        renderAdminManagementTables();
                    }
                }
            } catch (err) {
                console.error('Gagal memuat daftar pengguna:', err);
            }
        }

        async function fetchKelasForAdmin() {
            if (!currentUser || currentUser.role !== 'admin') return;
            try {
                const res = await fetch('/api/kelas', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const result = await res.json();
                    if (result.success && Array.isArray(result.data)) {
                        adminKelasList = result.data;
                        populateTambahUserKelasSelect();
                        renderAdminKelasSection();
                    }
                }
            } catch (err) {
                console.error('Gagal memuat daftar kelas:', err);
            }
        }

        function populateTambahUserKelasSelect() {
            const select = document.getElementById('add-user-kelas');
            if (!select) return;
            const prevVal = select.value;
            const classNames = [...new Set([
                ...adminKelasList.map(k => k.nama),
                ...adminUsersList.filter(u => u.kelas && u.kelas !== '-').map(u => u.kelas),
            ])];

            if (classNames.length === 0) {
                select.innerHTML = `<option value="">-- Belum ada kelas (tambahkan di Kelola Kelas) --</option>`;
            } else {
                select.innerHTML = classNames.map(k => `<option value="${escapeHtml(k)}">${escapeHtml(k)}</option>`).join('');
                if (prevVal && classNames.includes(prevVal)) {
                    select.value = prevVal;
                }
            }
        }

        function syncTambahUserRoleField() {
            const role = document.getElementById('add-user-role')?.value || 'siswa';
            const kelasWrapper = document.getElementById('add-user-kelas-wrapper');
            const kelasSelect = document.getElementById('add-user-kelas');
            const idLabel = document.getElementById('add-user-id-label');
            const idInput = document.getElementById('add-user-nisn-nip');
            const isSiswa = role === 'siswa';

            if (kelasWrapper) kelasWrapper.classList.toggle('hidden', !isSiswa);
            if (kelasSelect) kelasSelect.required = isSiswa;
            if (idLabel) idLabel.textContent = isSiswa ? 'NISN' : 'NIP';
            if (idInput) idInput.placeholder = isSiswa ? 'Contoh: 0076543299' : 'Contoh: 19850115201099';
        }

        function openTambahUserModal(defaultRole = 'siswa') {
            const modal = document.getElementById('modal-tambah-user');
            const roleSelect = document.getElementById('add-user-role');
            const nameInput = document.getElementById('add-user-name');
            const idInput = document.getElementById('add-user-nisn-nip');
            const emailInput = document.getElementById('add-user-email');
            const passInput = document.getElementById('add-user-password');

            if (roleSelect) roleSelect.value = defaultRole;
            if (nameInput) nameInput.value = '';
            if (idInput) idInput.value = '';
            if (emailInput) emailInput.value = '';
            if (passInput) passInput.value = '';

            populateTambahUserKelasSelect();
            syncTambahUserRoleField();
            if (modal) modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeTambahUserModal() {
            const modal = document.getElementById('modal-tambah-user');
            if (modal) modal.classList.add('hidden');
        }

        async function submitTambahUser(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('btn-submit-tambah-user');
            const role = document.getElementById('add-user-role')?.value || 'siswa';
            const name = document.getElementById('add-user-name')?.value.trim() || '';
            const nisnNip = document.getElementById('add-user-nisn-nip')?.value.trim() || '';
            const kelas = role === 'siswa' ? (document.getElementById('add-user-kelas')?.value || '') : null;
            const email = document.getElementById('add-user-email')?.value.trim() || '';
            const password = document.getElementById('add-user-password')?.value || '';

            if (role === 'siswa' && !kelas) {
                showToast('error', 'Kelas Belum Dipilih', 'Silakan tambahkan kelas terlebih dahulu di menu Kelola Kelas.');
                return false;
            }

            if (btn) btn.disabled = true;
            try {
                const res = await fetch('/api/users', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({
                        name,
                        nisn_nip: nisnNip,
                        role,
                        kelas,
                        email,
                        password
                    })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    const errMsg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal menambahkan user.');
                    showToast('error', 'Gagal Menyimpan', errMsg);
                    return false;
                }

                closeTambahUserModal();
                showToast('success', 'User Ditambahkan', data.message || 'Akun baru berhasil disimpan.');
                await fetchUsersForAdmin();
            } catch (err) {
                console.error('Tambah user error:', err);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            } finally {
                if (btn) btn.disabled = false;
            }
            return false;
        }

        function updateTambahKelasPreview() {
            const tingkat = document.getElementById('add-kelas-tingkat')?.value || '10';
            const jurusan = (document.getElementById('add-kelas-jurusan')?.value || '').trim().toUpperCase();
            const romawiMap = { '10': 'X', '11': 'XI', '12': 'XII' };
            const preview = document.getElementById('add-kelas-preview');
            if (preview) {
                const cleanJurusan = jurusan.replace(/^(XII|XI|X|12|11|10)[\s\-_\/]+/i, '').trim();
                preview.textContent = cleanJurusan ? `${romawiMap[tingkat]} ${cleanJurusan}` : `${romawiMap[tingkat]} ...`;
            }
        }

        function openTambahKelasModal() {
            const modal = document.getElementById('modal-tambah-kelas');
            const tingkatSelect = document.getElementById('add-kelas-tingkat');
            const jurusanInput = document.getElementById('add-kelas-jurusan');

            if (tingkatSelect) tingkatSelect.value = selectedAdminKelasTingkat || '10';
            if (jurusanInput) jurusanInput.value = '';
            updateTambahKelasPreview();
            if (modal) modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeTambahKelasModal() {
            const modal = document.getElementById('modal-tambah-kelas');
            if (modal) modal.classList.add('hidden');
        }

        async function submitTambahKelas(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('btn-submit-tambah-kelas');
            const tingkat = document.getElementById('add-kelas-tingkat')?.value || '10';
            const jurusan = document.getElementById('add-kelas-jurusan')?.value.trim() || '';

            if (btn) btn.disabled = true;
            try {
                const res = await fetch('/api/kelas', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ tingkat, jurusan })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    const errMsg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal menambahkan kelas.');
                    showToast('error', 'Gagal Menyimpan', errMsg);
                    return false;
                }

                closeTambahKelasModal();
                selectedAdminKelasTingkat = tingkat;
                showToast('success', 'Kelas Ditambahkan', data.message || 'Kelas baru berhasil disimpan.');
                await fetchKelasForAdmin();
            } catch (err) {
                console.error('Tambah kelas error:', err);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            } finally {
                if (btn) btn.disabled = false;
            }
            return false;
        }

        // =================================================================
        // THEME MANAGEMENT ENGINE (LIGHT & DARK MODE)
        // =================================================================
        function initTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            applyTheme(savedTheme, false);

            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if (localStorage.getItem('theme') === 'system') {
                    applyTheme('system', false);
                }
            });
        }

        function applyTheme(theme, notify = true) {
            const html = document.documentElement;
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            let isDark = false;
            if (theme === 'dark') isDark = true;
            else if (theme === 'light') isDark = false;
            else if (theme === 'system') isDark = prefersDark;

            localStorage.setItem('theme', theme);

            if (isDark) html.classList.add('dark');
            else html.classList.remove('dark');

            const headerIcon = document.getElementById('theme-toggle-icon');
            const btnTheme = document.getElementById('btn-theme-toggle');
            if (headerIcon) headerIcon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            if (btnTheme) {
                btnTheme.title = isDark ? 'Ubah ke Mode Terang (Light)' : 'Ubah ke Mode Gelap (Dark)';
                btnTheme.className = isDark
                    ? 'p-2.5 text-amber-400 hover:text-amber-300 rounded-full hover:bg-slate-800 transition-all focus:outline-none'
                    : 'p-2.5 text-slate-500 hover:text-slate-700 rounded-full hover:bg-slate-100 transition-all focus:outline-none';
            }

            const loginIcon = document.getElementById('theme-login-icon');
            const loginLabel = document.getElementById('theme-login-label');
            if (loginIcon) {
                loginIcon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
                loginIcon.className = isDark ? 'w-4 h-4 text-amber-400' : 'w-4 h-4 text-blue-600';
            }
            if (loginLabel) loginLabel.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';

            const landingIcon = document.getElementById('theme-landing-icon');
            const landingLabel = document.getElementById('theme-landing-label');
            if (landingIcon) {
                landingIcon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
                landingIcon.className = isDark ? 'w-4 h-4 text-amber-400' : 'w-4 h-4 text-blue-600';
            }
            if (landingLabel) landingLabel.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';

            const cardLight = document.getElementById('theme-card-light');
            const cardDark = document.getElementById('theme-card-dark');
            const cardSystem = document.getElementById('theme-card-system');
            const badgeLight = document.getElementById('badge-theme-light');
            const badgeDark = document.getElementById('badge-theme-dark');
            const badgeSystem = document.getElementById('badge-theme-system');

            if (cardLight && cardDark && cardSystem) {
                [cardLight, cardDark, cardSystem].forEach(c => {
                    c.className = "p-5 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-slate-200 hover:border-slate-300";
                });
                if (badgeLight) badgeLight.classList.add('hidden');
                if (badgeDark) badgeDark.classList.add('hidden');
                if (badgeSystem) badgeSystem.classList.add('hidden');

                if (theme === 'light') {
                    cardLight.className = "p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-blue-500 bg-blue-50/20";
                    if (badgeLight) badgeLight.classList.remove('hidden');
                } else if (theme === 'dark') {
                    cardDark.className = "p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-blue-500 bg-blue-50/20";
                    if (badgeDark) badgeDark.classList.remove('hidden');
                } else if (theme === 'system') {
                    cardSystem.className = "p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between space-y-4 hover:shadow-md border-blue-500 bg-blue-50/20";
                    if (badgeSystem) badgeSystem.classList.remove('hidden');
                }
            }

            lucide.createIcons();

            if (notify) {
                const label = theme === 'dark' ? 'Mode Gelap (Dark)' : (theme === 'light' ? 'Mode Terang (Light)' : 'Mode Otomatis (Sistem)');
                showToast('info', 'Tema Diperbarui', `Tema antarmuka sistem telah diubah ke ${label}.`);
            }
        }

        function toggleTheme() {
            const isCurrentlyDark = document.documentElement.classList.contains('dark');
            applyTheme(isCurrentlyDark ? 'light' : 'dark', true);
        }

        function toggleNotificationDropdown(event) {
            if (event) event.stopPropagation();
            closeProfileDropdown();
            const dd = document.getElementById('notification-dropdown');
            if (dd) dd.classList.toggle('hidden');
        }

        function toggleProfileDropdown(event) {
            if (event) event.stopPropagation();
            const notifDd = document.getElementById('notification-dropdown');
            if (notifDd) notifDd.classList.add('hidden');
            const dd = document.getElementById('profile-dropdown');
            if (dd) dd.classList.toggle('hidden');
            lucide.createIcons();
        }

        function closeProfileDropdown() {
            const dd = document.getElementById('profile-dropdown');
            if (dd) dd.classList.add('hidden');
        }

        function markAllNotificationsRead() {
            const dot = document.getElementById('notif-badge-dot');
            const count = document.getElementById('notif-count-badge');
            if (dot) dot.classList.add('hidden');
            if (count) count.textContent = '0 Baru';
        }

        document.addEventListener('click', (e) => {
            const dd = document.getElementById('notification-dropdown');
            const bell = document.getElementById('btn-notification-bell');
            if (dd && !dd.classList.contains('hidden') && !dd.contains(e.target) && (!bell || !bell.contains(e.target))) {
                dd.classList.add('hidden');
            }

            const profDd = document.getElementById('profile-dropdown');
            const profBtn = document.getElementById('btn-profile-menu');
            if (profDd && !profDd.classList.contains('hidden') && !profDd.contains(e.target) && (!profBtn || !profBtn.contains(e.target))) {
                profDd.classList.add('hidden');
            }
        });

        function initFormTimeConstraints() {
            const inputTanggal = document.getElementById('form-tanggal');
            const inputKeluar = document.getElementById('form-jam-keluar');
            const inputKembali = document.getElementById('form-jam-kembali');
            const { dateStr, timeStr } = getJakartaNowParts();

            if (inputTanggal) {
                inputTanggal.min = dateStr;
                if (!inputTanggal.value) inputTanggal.value = dateStr;
            }

            if (inputKeluar) {
                inputKeluar.min = '07:00';
                inputKeluar.max = '15:30';
                if (!inputKeluar.value) {
                    inputKeluar.value = (timeStr >= '07:00' && timeStr <= '15:30') ? timeStr : '08:00';
                }
                const syncMinKembali = () => {
                    if (!inputKembali) return;
                    const minVal = getNextMinuteTime(inputKeluar.value || '07:00');
                    inputKembali.min = minVal;
                    inputKembali.max = '16:00';
                    if (!inputKembali.value || inputKembali.value <= inputKeluar.value) {
                        inputKembali.value = minVal <= '16:00' ? minVal : '16:00';
                    }
                };
                const validateKembaliInput = () => {
                    if (!inputKembali || !inputKeluar.value || !inputKembali.value) return;
                    if (inputKembali.value <= inputKeluar.value) {
                        const minVal = getNextMinuteTime(inputKeluar.value);
                        inputKembali.value = minVal <= '16:00' ? minVal : '16:00';
                        showToast('error', 'Waktu Estimasi Tidak Valid', 'Jam estimasi kembali tidak boleh kurang dari atau sama dengan jam keluar.');
                    }
                };

                if (!inputKeluar.dataset.bound) {
                    inputKeluar.dataset.bound = '1';
                    inputKeluar.addEventListener('input', syncMinKembali);
                    inputKeluar.addEventListener('change', syncMinKembali);
                }
                if (inputKembali && !inputKembali.dataset.bound) {
                    inputKembali.dataset.bound = '1';
                    inputKembali.addEventListener('change', validateKembaliInput);
                    inputKembali.addEventListener('blur', validateKembaliInput);
                }
                syncMinKembali();
            }
        }

        document.addEventListener('DOMContentLoaded', async () => {
            initTheme();
            initFormTimeConstraints();
            lucide.createIcons();

            const initialPath = window.location.pathname;
            const initialRoute = initialPath === '/' ? 'landing'
                : (initialPath === '/login' ? 'login'
                : (initialPath === '/dashboard' ? 'dashboard' : (PATH_TO_TAB_MAP[initialPath] || INITIAL_ROUTE)));

            setInterval(() => {
                if (currentUser) {
                    fetchPerizinanFromApi(true);
                }
            }, 10000);

            try {
                const res = await fetch('/api/me', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    if (data.success && data.user) {
                        await activateAuthenticatedUser(data.user, false, initialRoute);
                        return;
                    }
                }
            } catch (err) {
                console.log('Belum ada sesi aktif.');
            }

            updateLandingCtaState();
            if (initialRoute === 'landing') {
                showView('landing', false);
            } else {
                showView('login', true, true);
            }
        });

        window.addEventListener('popstate', () => {
            const path = window.location.pathname;
            if (path === '/') {
                updateLandingCtaState();
                showView('landing', false);
                return;
            }
            if (path === '/login') {
                if (currentUser) {
                    showView('dashboard', false);
                    switchTab(getDefaultDashboardTab(currentUser.role), null, true, true);
                } else {
                    showView('login', false);
                }
                return;
            }
            const tabFromPath = PATH_TO_TAB_MAP[path];
            if (currentUser) {
                showView('dashboard', false);
                if (tabFromPath && canRoleAccessTab(currentUser.role, tabFromPath)) {
                    switchTab(tabFromPath, null, false);
                } else {
                    switchTab(getDefaultDashboardTab(currentUser.role), null, true, true);
                }
            } else {
                showView('login', true, true);
            }
        });

        // Toast Engine
        function showToast(type, title, message) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            let bgClass = "bg-slate-900 text-white";
            let iconName = "info";

            if (type === 'success') {
                bgClass = "bg-emerald-600 text-white shadow-emerald-600/30";
                iconName = "check-circle-2";
            } else if (type === 'error' || type === 'reject') {
                bgClass = "bg-rose-600 text-white shadow-rose-600/30";
                iconName = "x-circle";
            } else if (type === 'info') {
                bgClass = "bg-blue-600 text-white shadow-blue-600/30";
                iconName = "info";
            }

            toast.className = `${bgClass} p-4 rounded-2xl shadow-xl flex items-start space-x-3 pointer-events-auto toast-animate text-xs border border-white/10`;
            toast.innerHTML = `
                <div class="p-1 bg-white/20 rounded-lg shrink-0 mt-0.5">
                    <i data-lucide="${iconName}" class="w-4 h-4 text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-extrabold text-xs tracking-tight">${title}</h4>
                    <p class="text-[11px] opacity-90 leading-snug mt-0.5">${message}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-white/70 hover:text-white p-0.5">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                </button>
            `;

            container.appendChild(toast);
            lucide.createIcons();

            setTimeout(() => {
                if (toast && toast.parentElement) {
                    toast.style.opacity = '0';
                    toast.style.transition = 'opacity 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 4500);
        }

        function getInitials(name) {
            if (!name) return 'U';
            return name.split(' ').filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join('');
        }

        function getDefaultDashboardTab(role) {
            if (role === 'siswa') return 'siswa-dashboard';
            if (role === 'guru') return 'guru-dashboard';
            if (role === 'satpam') return 'satpam-aktif';
            if (role === 'admin') return 'admin-dashboard';
            return 'siswa-dashboard';
        }

        async function activateAuthenticatedUser(user, notify = true, requestedRoute = null) {
            currentUser = user;
            loggedUserRole = user.role;
            updateLandingCtaState();

            const sidebarSiswa = document.getElementById('sidebar-siswa');
            const sidebarGuru = document.getElementById('sidebar-guru');
            const sidebarSatpam = document.getElementById('sidebar-satpam');
            const sidebarAdmin = document.getElementById('sidebar-admin');

            [sidebarSiswa, sidebarGuru, sidebarSatpam, sidebarAdmin].forEach(el => {
                if (el) el.classList.add('hidden');
            });

            const userName = document.getElementById('logged-user-name');
            const userRole = document.getElementById('logged-user-role');
            const userAvatar = document.getElementById('user-avatar-badge');
            const dropName = document.getElementById('profile-dropdown-name');
            const dropMeta = document.getElementById('profile-dropdown-meta');
            const dropSiswaBtn = document.getElementById('profile-dropdown-siswa-btn');
            const initials = getInitials(user.name);

            if (userName) userName.textContent = user.name;
            if (dropName) dropName.textContent = user.name;
            if (dropMeta) dropMeta.textContent = `${user.role.toUpperCase()} • ${user.nisn_nip}`;
            if (dropSiswaBtn) dropSiswaBtn.classList.toggle('hidden', user.role !== 'siswa');

            if (user.role === 'siswa') {
                if (sidebarSiswa) sidebarSiswa.classList.remove('hidden');
                if (userRole) userRole.textContent = `Siswa (${user.kelas || '-'})`;
                if (userAvatar) {
                    userAvatar.textContent = initials;
                    userAvatar.className = "w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow";
                }
                const welcomeName = document.getElementById('siswa-welcome-name');
                const welcomeMeta = document.getElementById('siswa-welcome-meta');
                const formNama = document.getElementById('form-nama-siswa');
                const formKelas = document.getElementById('form-kelas-siswa');
                const profAvatar = document.getElementById('profil-avatar');
                const profNama = document.getElementById('profil-nama');
                const profMeta = document.getElementById('profil-meta');
                const profNisn = document.getElementById('profil-nisn');
                const profKelas = document.getElementById('profil-kelas');

                if (welcomeName) welcomeName.textContent = `Selamat Datang, ${user.name}`;
                if (welcomeMeta) welcomeMeta.textContent = `${user.kelas || '-'} • NISN ${user.nisn_nip}`;
                if (formNama) formNama.value = user.name;
                if (formKelas) formKelas.value = user.kelas || '-';
                if (profAvatar) profAvatar.textContent = initials;
                if (profNama) profNama.textContent = user.name;
                if (profMeta) profMeta.textContent = `Siswa Aktif • ${user.kelas || '-'}`;
                if (profNisn) profNisn.textContent = user.nisn_nip;
                if (profKelas) profKelas.textContent = user.kelas || '-';
            } else if (user.role === 'guru') {
                if (sidebarGuru) sidebarGuru.classList.remove('hidden');
                if (userRole) userRole.textContent = "Guru Piket";
                if (userAvatar) {
                    userAvatar.textContent = initials;
                    userAvatar.className = "w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow";
                }
            } else if (user.role === 'satpam') {
                if (sidebarSatpam) sidebarSatpam.classList.remove('hidden');
                if (userRole) userRole.textContent = "Satpam Gerbang";
                if (userAvatar) {
                    userAvatar.textContent = initials;
                    userAvatar.className = "w-8 h-8 rounded-full bg-amber-600 text-white flex items-center justify-center font-bold text-xs shadow";
                }
            } else if (user.role === 'admin') {
                if (sidebarAdmin) sidebarAdmin.classList.remove('hidden');
                if (userRole) userRole.textContent = "System Admin";
                if (userAvatar) {
                    userAvatar.textContent = initials;
                    userAvatar.className = "w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow";
                }
                fetchUsersForAdmin();
                fetchKelasForAdmin();
            }

            await fetchPerizinanFromApi();

            if (!notify && requestedRoute === 'landing') {
                showView('landing', false);
                lucide.createIcons();
                return;
            }

            showView('dashboard', false);
            const targetTab = (requestedRoute && canRoleAccessTab(user.role, requestedRoute))
                ? requestedRoute
                : getDefaultDashboardTab(user.role);
            switchTab(targetTab, null, true, !notify);

            if (notify) {
                const roleNames = { siswa: 'Siswa', guru: 'Guru Piket', satpam: 'Satpam Gerbang', admin: 'Administrator' };
                showToast('info', 'Selamat Datang', `Login berhasil sebagai ${roleNames[user.role] || user.role} (${user.name}).`);
            }
        }

        // Single Login Handler (NISN/NIP -> Auto Redirect by DB Role)
        async function handleLoginSubmit(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }

            const inputUser = document.getElementById('input-username');
            const inputPass = document.getElementById('input-password');
            const errBox = document.getElementById('login-error-alert');
            const btnSubmit = document.getElementById('btn-submit-login');

            if (errBox) {
                errBox.classList.add('hidden');
                errBox.textContent = '';
            }

            const nisnNip = inputUser ? inputUser.value.trim() : '';
            const password = inputPass ? inputPass.value : '';

            if (!nisnNip || !password) {
                if (errBox) {
                    errBox.textContent = 'NISN/NIP dan password wajib diisi.';
                    errBox.classList.remove('hidden');
                }
                return false;
            }

            if (btnSubmit) btnSubmit.disabled = true;

            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ nisn_nip: nisnNip, password })
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    const msg = data.message || 'NISN/NIP atau password salah.';
                    if (errBox) {
                        errBox.textContent = msg;
                        errBox.classList.remove('hidden');
                    }
                    showToast('error', 'Login Gagal', msg);
                    return false;
                }

                if (data.csrf_token) setCsrfToken(data.csrf_token);
                await activateAuthenticatedUser(data.user, true);
            } catch (err) {
                console.error("Login Error:", err);
                showToast('error', 'Kesalahan Jaringan', 'Tidak dapat terhubung ke server autentikasi.');
            } finally {
                if (btnSubmit) btnSubmit.disabled = false;
            }

            return false;
        }

        // HELPER: Cek apakah siswa memiliki izin aktif (PENDING atau DISETUJUI)
        function getActivePermitForStudent() {
            if (!currentUser) return null;
            return masterArchiveDatabase.find(r =>
                ((r.nisn && r.nisn === currentUser.nisn_nip) || r.nama === currentUser.name) &&
                (r.status === 'PENDING' || r.status === 'DISETUJUI')
            );
        }

        // Action: Siswa Klik Tombol "+ Ajukan Izin Baru"
        function handleKlikAjukanIzin() {
            const activePermit = getActivePermitForStudent();
            if (activePermit) {
                if (activePermit.status === 'PENDING') {
                    showToast('reject', 'Pengajuan Terkunci', 'Anda masih memiliki permohonan izin berstatus PENDING. Harap tunggu persetujuan Guru Piket atau batalkan permohonan.');
                } else if (activePermit.status === 'DISETUJUI') {
                    showToast('reject', 'Pengajuan Terkunci', 'Izin Anda masih berstatus DISETUJUI. Silakan lapor ke Guru Piket atau Satpam Gerbang saat kembali ke sekolah.');
                }
                switchTab('siswa-ajukan');
                return;
            }

            if (!isWithinOperationalHours()) {
                showToast('error', 'Di Luar Jam Operasional', 'Formulir pengajuan izin hanya dibuka pukul 07:00 hingga 15:30 WIB.');
            }
            switchTab('siswa-ajukan');
        }

        // Action: Siswa Batalkan Izin yang Masih Berstatus PENDING
        async function handleBatalPendingActivePermit() {
            const activePermit = getActivePermitForStudent();
            if (!activePermit || activePermit.status !== 'PENDING') {
                showToast('info', 'Informasi', 'Hanya permohonan berstatus PENDING yang dapat dibatalkan.');
                return;
            }

            if (!confirm('Apakah Anda yakin ingin membatalkan pengajuan izin keluar ini?')) {
                return;
            }

            try {
                const res = await fetch(`/api/perizinan/${activePermit.id}/batal`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast('error', 'Gagal Membatalkan', data.message || 'Pengajuan tidak dapat dibatalkan.');
                    await fetchPerizinanFromApi();
                    return;
                }

                showToast('info', 'Pengajuan Dibatalkan', 'Pengajuan izin keluar berhasil dibatalkan.');
                await fetchPerizinanFromApi();
            } catch (e) {
                console.error('Gagal membatalkan izin:', e);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            }
        }

        function openLaporGerbangModal(permitId = null) {
            const activePermit = permitId
                ? masterArchiveDatabase.find(r => r.id === permitId)
                : getActivePermitForStudent();
            if (!activePermit || activePermit.status !== 'DISETUJUI') {
                showToast('info', 'Informasi', 'Pemberitahuan tiba di gerbang hanya tersedia saat izin berstatus DISETUJUI.');
                return;
            }
            const idInput = document.getElementById('lapor-gerbang-permit-id');
            const tujuanSelect = document.getElementById('lapor-gerbang-tujuan');
            const pesanInput = document.getElementById('lapor-gerbang-pesan');
            if (idInput) idInput.value = activePermit.id;
            if (tujuanSelect) tujuanSelect.value = activePermit.tujuanLaporGerbang || 'keduanya';
            if (pesanInput) pesanInput.value = activePermit.pesanGerbang || '';
            const modal = document.getElementById('modal-lapor-gerbang');
            if (modal) modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeLaporGerbangModal() {
            const modal = document.getElementById('modal-lapor-gerbang');
            if (modal) modal.classList.add('hidden');
        }

        async function submitLaporGerbang(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('btn-submit-lapor-gerbang');
            const permitId = document.getElementById('lapor-gerbang-permit-id')?.value;
            const tujuan = document.getElementById('lapor-gerbang-tujuan')?.value || 'keduanya';
            const pesan = document.getElementById('lapor-gerbang-pesan')?.value.trim() || '';
            if (!permitId) return false;

            if (btn) btn.disabled = true;
            try {
                const res = await fetch(`/api/perizinan/${permitId}/lapor-gerbang`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ tujuan, pesan })
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast('error', 'Gagal Mengirim', data.message || 'Gagal mengirim pemberitahuan ke petugas.');
                    return false;
                }
                closeLaporGerbangModal();
                showToast('success', 'Pemberitahuan Terkirim!', data.message || 'Guru Piket / Satpam telah diberitahu.');
                await fetchPerizinanFromApi();
            } catch (err) {
                console.error('Lapor gerbang error:', err);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            } finally {
                if (btn) btn.disabled = false;
            }
            return false;
        }

        // Render UI Form Ajukan Siswa: Blocked State / Outside Hours / Form Aktif
        function renderSiswaFormAjukanState() {
            const activePermit = getActivePermitForStudent();
            const containerBlocked = document.getElementById('container-ajukan-blocked');
            const containerOutside = document.getElementById('container-ajukan-outside-hours');
            const containerForm = document.getElementById('container-form-ajukan');

            if (!containerBlocked || !containerForm || !containerOutside) return;

            if (activePermit) {
                containerBlocked.classList.remove('hidden');
                containerOutside.classList.add('hidden');
                containerForm.classList.add('hidden');

                const statusBadge = document.getElementById('blocked-status-badge');
                const iconBox = document.getElementById('blocked-icon-box');
                const msgDesc = document.getElementById('blocked-message-desc');
                const permitDate = document.getElementById('blocked-permit-date');
                const permitAlasan = document.getElementById('blocked-permit-alasan');
                const permitJam = document.getElementById('blocked-permit-jam');
                const infoKonfirmasi = document.getElementById('info-blocked-konfirmasi');
                const btnBatal = document.getElementById('btn-blocked-batal');

                if (statusBadge) {
                    statusBadge.textContent = activePermit.status;
                    statusBadge.className = activePermit.status === 'DISETUJUI'
                        ? 'px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200'
                        : 'px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-amber-100 text-amber-700 border border-amber-200';
                }

                if (permitDate) permitDate.textContent = activePermit.tanggal;
                if (permitAlasan) permitAlasan.textContent = activePermit.alasan;
                if (permitJam) permitJam.textContent = `${activePermit.jamKeluar} - ${activePermit.jamKembali} WIB`;

                    const btnLaporGerbang = document.getElementById('btn-blocked-lapor-gerbang');
                    if (activePermit.status === 'PENDING') {
                        if (iconBox) {
                            iconBox.className = "w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 shadow-sm mt-0.5";
                            iconBox.innerHTML = '<i data-lucide="clock" class="w-6 h-6"></i>';
                        }
                        if (msgDesc) {
                            msgDesc.textContent = 'Permohonan izin Anda saat ini masih berstatus PENDING dan sedang berada dalam antrean Guru Piket. Anda tidak dapat mengajukan izin baru sebelum permohonan ini diproses.';
                        }
                        if (infoKonfirmasi) infoKonfirmasi.classList.add('hidden');
                        if (btnLaporGerbang) btnLaporGerbang.classList.add('hidden');
                        if (btnBatal) btnBatal.classList.remove('hidden');
                    } else if (activePermit.status === 'DISETUJUI') {
                        if (iconBox) {
                            iconBox.className = "w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 shadow-sm mt-0.5";
                            iconBox.innerHTML = '<i data-lucide="shield-alert" class="w-6 h-6"></i>';
                        }
                        if (msgDesc) {
                            msgDesc.textContent = activePermit.sudahDiGerbang
                                ? `Pemberitahuan tiba di gerbang telah dikirim ke ${getGateTargetLabel(activePermit.tujuanLaporGerbang)} (${activePermit.waktuLaporGerbang || '-'} WIB). Mohon tunggu petugas membukakan gerbang.`
                                : 'Izin keluar Anda telah DISETUJUI. Jika sudah tiba kembali di depan gerbang sekolah, Anda dapat menghubungi Guru Piket atau Satpam melalui tombol di bawah.';
                        }
                        if (infoKonfirmasi) infoKonfirmasi.classList.remove('hidden');
                        if (btnLaporGerbang) btnLaporGerbang.classList.remove('hidden');
                        if (btnBatal) btnBatal.classList.add('hidden');
                    }
                lucide.createIcons();
                return;
            }

            if (!isWithinOperationalHours()) {
                containerBlocked.classList.add('hidden');
                containerOutside.classList.remove('hidden');
                containerForm.classList.add('hidden');
                const { timeStr } = getJakartaNowParts();
                const desc = document.getElementById('outside-hours-desc');
                if (desc) {
                    desc.textContent = `Akses formulir pengajuan izin keluar siswa hanya dibuka pada jam operasional aktif sekolah pukul 07:00 hingga 15:30 WIB. Waktu saat ini: ${timeStr} WIB.`;
                }
                lucide.createIcons();
                return;
            }

            containerBlocked.classList.add('hidden');
            containerOutside.classList.add('hidden');
            containerForm.classList.remove('hidden');
            initFormTimeConstraints();
        }

        // Action: Siswa Submit Permohonan Izin Baru (Validasi Jam Operasional, after:jam_keluar & Proteksi Izin Ganda)
        async function handleFormKirimPermohonan(e) {
            if (e) e.preventDefault();

            if (!isWithinOperationalHours()) {
                showToast('error', 'Di Luar Jam Operasional', 'Pengajuan izin hanya dibuka pada pukul 07:00 hingga 15:30 WIB.');
                renderSiswaFormAjukanState();
                return false;
            }

            const activePermit = getActivePermitForStudent();
            if (activePermit) {
                showToast('reject', 'Pengajuan Ditolak', `Anda masih memiliki izin berstatus ${activePermit.status}.`);
                renderSiswaDashboard();
                renderSiswaFormAjukanState();
                return false;
            }

            const alasan = document.getElementById('form-alasan-select').value;
            const jamKeluar = document.getElementById('form-jam-keluar').value;
            const jamKembali = document.getElementById('form-jam-kembali').value;
            const tanggalInput = document.getElementById('form-tanggal').value;
            const keterangan = document.getElementById('form-keterangan')?.value || '';

            if (!jamKeluar || !jamKembali || jamKembali <= jamKeluar) {
                showToast('error', 'Waktu Tidak Valid', 'Perkiraan Jam Kembali harus lebih besar dari Jam Keluar.');
                return false;
            }

            if (jamKeluar < '07:00' || jamKeluar > '15:30') {
                showToast('error', 'Jam Keluar Di Luar Operasional', 'Jam keluar harus berada di antara 07:00 dan 15:30 WIB.');
                return false;
            }

            try {
                const res = await fetch('/api/perizinan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({
                        tanggal: tanggalInput,
                        jam_keluar: jamKeluar,
                        jam_kembali: jamKembali,
                        alasan: alasan,
                        keterangan: keterangan
                    })
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    const errMsg = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Pengajuan izin ditolak.');
                    showToast('error', 'Pengajuan Ditolak', errMsg);
                    await fetchPerizinanFromApi();
                    return false;
                }

                showToast('success', 'Pengajuan Berhasil Dikirim!', 'Permohonan izin Anda telah masuk ke antrean Guru Piket.');
                await fetchPerizinanFromApi();
                switchTab('siswa-dashboard');
            } catch (err) {
                console.error('Submit permit error:', err);
                showToast('error', 'Gagal Mengirim', 'Terjadi kesalahan saat menghubungi server.');
            }

            return false;
        }

        // Render Siswa Dashboard
        function renderSiswaDashboard() {
            if (!currentUser) return;
            const sortedData = getSortedMasterDatabase();
            const activePermit = getActivePermitForStudent();
            const myData = activePermit || sortedData[0] || { jamKeluar: '-', jamKembali: '-', tanggal: '-', status: 'SELESAI', alasan: '-' };

            const statusBadge = document.getElementById('siswa-status-badge');
            const statusSub = document.getElementById('siswa-status-subtext');
            const jamKeluarCard = document.getElementById('siswa-jam-keluar-card');
            const jamKembaliCard = document.getElementById('siswa-jam-kembali-card');
            const tanggalCard = document.getElementById('siswa-tanggal-card');

            if (jamKeluarCard) jamKeluarCard.textContent = myData.jamKeluar;
            if (jamKembaliCard) jamKembaliCard.textContent = myData.jamKembali;
            if (tanggalCard) tanggalCard.textContent = myData.tanggal;

            const btnAjukan = document.getElementById('btn-ajukan-baru-dashboard');
            if (btnAjukan) {
                if (activePermit) {
                    btnAjukan.className = "inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-600 rounded-xl text-xs font-bold transition-all shadow-none";
                    btnAjukan.innerHTML = `<i data-lucide="lock" class="w-4 h-4 text-slate-500"></i><span>Izin Sedang Aktif (${activePermit.status})</span>`;
                    btnAjukan.title = `Tidak dapat mengajukan izin baru saat status masih ${activePermit.status}`;
                } else if (!isWithinOperationalHours()) {
                    btnAjukan.className = "inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-rose-100 hover:bg-rose-200 text-rose-700 rounded-xl text-xs font-bold transition-all";
                    btnAjukan.innerHTML = `<i data-lucide="clock-alert" class="w-4 h-4"></i><span>Di Luar Jam Operasional (07:00-15:30)</span>`;
                } else {
                    btnAjukan.className = "inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-600/25 text-xs font-bold transition-all";
                    btnAjukan.innerHTML = `<i data-lucide="plus" class="w-4 h-4"></i><span>+ Ajukan Izin Baru</span>`;
                    btnAjukan.title = "Ajukan izin keluar baru";
                }
            }

            const banner = document.getElementById('siswa-active-permit-banner');
            const bannerIconBg = document.getElementById('banner-icon-bg');
            const bannerTitle = document.getElementById('banner-title');
            const bannerDesc = document.getElementById('banner-desc');
            const bannerAction = document.getElementById('banner-action-area');

            if (banner && bannerTitle && bannerDesc && bannerAction) {
                if (activePermit && activePermit.status === 'PENDING') {
                    banner.classList.remove('hidden');
                    banner.className = "p-4 rounded-2xl border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs transition-all shadow-sm bg-amber-50 border-amber-200 text-amber-900";
                    if (bannerIconBg) {
                        bannerIconBg.className = "p-2 rounded-xl shrink-0 mt-0.5 bg-amber-100 text-amber-700";
                        bannerIconBg.innerHTML = '<i data-lucide="clock" class="w-5 h-5"></i>';
                    }
                    bannerTitle.textContent = "Pengajuan Izin Keluar Sedang Diproses (PENDING)";
                    bannerDesc.textContent = `Anda memiliki permohonan izin keluar (${activePermit.jamKeluar} - ${activePermit.jamKembali} WIB, alasan: "${activePermit.alasan}") yang sedang menunggu verifikasi Guru Piket.`;
                    bannerAction.innerHTML = `
                        <button onclick="handleBatalPendingActivePermit()" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-xs shadow-sm transition-all whitespace-nowrap flex items-center space-x-1.5">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                            <span>Batalkan Antrean</span>
                        </button>
                    `;
                } else if (activePermit && activePermit.status === 'DISETUJUI') {
                    banner.classList.remove('hidden');
                    banner.className = "p-4 rounded-2xl border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs transition-all shadow-sm bg-emerald-50 border-emerald-200 text-emerald-900";
                    if (bannerIconBg) {
                        bannerIconBg.className = "p-2 rounded-xl shrink-0 mt-0.5 bg-emerald-100 text-emerald-700";
                        bannerIconBg.innerHTML = '<i data-lucide="check-circle-2" class="w-5 h-5"></i>';
                    }
                    bannerTitle.textContent = activePermit.sudahDiGerbang
                        ? `Menunggu Gerbang Dibuka — Dilaporkan ke ${getGateTargetLabel(activePermit.tujuanLaporGerbang)} (${activePermit.waktuLaporGerbang || '-'} WIB)`
                        : "Izin Keluar Aktif: Anda Sedang Berada di Luar Sekolah (DISETUJUI)";
                    bannerDesc.textContent = activePermit.sudahDiGerbang
                        ? `Pemberitahuan Anda ("${activePermit.pesanGerbang || 'Sudah di depan gerbang'}") sudah dikirim ke ${getGateTargetLabel(activePermit.tujuanLaporGerbang)}. Guru Piket atau Satpam akan segera membukakan gerbang dan mengonfirmasi masuk.`
                        : `Izin keluar telah disetujui hingga pukul ${activePermit.jamKembali} WIB. Jika Anda sudah kembali dan berada di depan gerbang (misal gerbang masih tertutup), klik tombol hubungi Guru Piket / Satpam.`;
                    bannerAction.innerHTML = `
                        <button type="button" onclick="openLaporGerbangModal(${activePermit.id})" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs shadow-sm transition-all whitespace-nowrap inline-flex items-center space-x-1.5">
                            <i data-lucide="megaphone" class="w-3.5 h-3.5"></i>
                            <span>${activePermit.sudahDiGerbang ? 'Kirim Ulang / Ubah Tujuan' : 'Sudah di Depan Gerbang'}</span>
                        </button>
                    `;
                } else {
                    banner.classList.add('hidden');
                }
            }

            const notifListContainer = document.getElementById('notif-list-container');
            if (notifListContainer && !document.getElementById('notif-item-title')) {
                notifListContainer.innerHTML = `
                    <div class="p-3.5 hover:bg-slate-50/80 transition-colors flex items-start space-x-3 cursor-pointer text-xs" onclick="switchTab(getDefaultDashboardTab(loggedUserRole))">
                        <div id="notif-icon-bg" class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-0.5">
                                <span id="notif-item-title" class="font-extrabold text-slate-800">Status Izin</span>
                                <span id="notif-item-time" class="text-[10px] text-slate-400 font-medium">Baru saja</span>
                            </div>
                            <p id="notif-item-desc" class="text-slate-500 leading-snug">-</p>
                        </div>
                    </div>
                `;
            }
            const notifTitle = document.getElementById('notif-item-title');
            const notifDesc = document.getElementById('notif-item-desc');
            const notifIconBg = document.getElementById('notif-icon-bg');

            if (myData.status === 'PENDING') {
                if (statusBadge) {
                    statusBadge.textContent = 'PENDING';
                    statusBadge.className = 'inline-block px-3 py-1 text-xs font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200';
                }
                if (statusSub) statusSub.textContent = 'Menunggu persetujuan guru piket';
                if (notifTitle) {
                    notifTitle.textContent = "Status Izin: PENDING";
                    notifDesc.textContent = `Pengajuan izin keluar Anda (${myData.jamKeluar} WIB) sedang menunggu persetujuan guru piket.`;
                    notifIconBg.className = "w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm";
                    notifIconBg.innerHTML = '<i data-lucide="clock" class="w-5 h-5"></i>';
                }
            } else if (myData.status === 'DISETUJUI') {
                if (statusBadge) {
                    statusBadge.textContent = 'DISETUJUI';
                    statusBadge.className = 'inline-block px-3 py-1 text-xs font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200';
                }
                if (statusSub) statusSub.textContent = 'Izin disetujui! Lapor ke Guru Piket / Satpam Gerbang saat kembali.';
                if (notifTitle) {
                    notifTitle.textContent = "Status Izin: DISETUJUI";
                    notifDesc.textContent = `Izin keluar Anda (${myData.jamKeluar} WIB) disetujui. Harap kembali sebelum jam ${myData.jamKembali} WIB.`;
                    notifIconBg.className = "w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm";
                    notifIconBg.innerHTML = '<i data-lucide="check-circle-2" class="w-5 h-5"></i>';
                }
            } else if (myData.status === 'SELESAI') {
                if (statusBadge) {
                    statusBadge.textContent = 'SELESAI';
                    statusBadge.className = 'inline-block px-3 py-1 text-xs font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200';
                }
                if (statusSub) statusSub.textContent = 'Kepulangan ke sekolah telah dikonfirmasi petugas.';
                if (notifTitle) {
                    notifTitle.textContent = "Status Izin: SELESAI";
                    notifDesc.textContent = `Konfirmasi kehadiran kembali sekolah telah dicatat petugas.`;
                    notifIconBg.className = "w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 mt-0.5 shadow-sm";
                    notifIconBg.innerHTML = '<i data-lucide="check-check" class="w-5 h-5"></i>';
                }
            } else if (myData.status === 'DITOLAK') {
                if (statusBadge) {
                    statusBadge.textContent = 'DITOLAK';
                    statusBadge.className = 'inline-block px-3 py-1 text-xs font-bold rounded-md bg-rose-100 text-rose-700 border border-rose-200';
                }
                if (statusSub) statusSub.textContent = 'Permohonan izin Anda sebelumnya ditolak oleh Guru Piket.';
                if (notifTitle) {
                    notifTitle.textContent = "Status Izin: DITOLAK";
                    notifDesc.textContent = `Pengajuan izin Anda ditolak oleh Guru Piket.`;
                    notifIconBg.className = "w-9 h-9 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm";
                    notifIconBg.innerHTML = '<i data-lucide="x-circle" class="w-5 h-5"></i>';
                }
            } else if (myData.status === 'DIBATALKAN') {
                if (statusBadge) {
                    statusBadge.textContent = 'DIBATALKAN';
                    statusBadge.className = 'inline-block px-3 py-1 text-xs font-bold rounded-md bg-slate-100 text-slate-600 border border-slate-300';
                }
                if (statusSub) statusSub.textContent = 'Pengajuan izin sebelumnya telah dibatalkan.';
                if (notifTitle) {
                    notifTitle.textContent = "Status Izin: DIBATALKAN";
                    notifDesc.textContent = `Permohonan izin Anda telah dibatalkan.`;
                    notifIconBg.className = "w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 mt-0.5 shadow-sm";
                    notifIconBg.innerHTML = '<i data-lucide="info" class="w-5 h-5"></i>';
                }
            }

            const tbody = document.getElementById('siswa-table-body');
            const riwayatTbody = document.getElementById('siswa-riwayat-table-body');
            const mobileList = document.getElementById('siswa-mobile-list');
            const riwayatMobileList = document.getElementById('siswa-riwayat-mobile-list');

            if (tbody) tbody.innerHTML = '';
            if (riwayatTbody) riwayatTbody.innerHTML = '';
            if (mobileList) mobileList.innerHTML = '';
            if (riwayatMobileList) riwayatMobileList.innerHTML = '';

            if (sortedData.length === 0) {
                if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 font-medium">Belum ada riwayat pengajuan izin.</td></tr>`;
                if (riwayatTbody) riwayatTbody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-slate-400 font-medium">Belum ada riwayat pengajuan izin.</td></tr>`;
                if (mobileList) mobileList.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Belum ada riwayat pengajuan izin.</div>`;
                if (riwayatMobileList) riwayatMobileList.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Belum ada riwayat pengajuan izin.</div>`;
                lucide.createIcons();
                return;
            }

            sortedData.forEach(item => {
                let badgeClass = "bg-amber-100 text-amber-700 border-amber-200";
                if (item.status === 'DISETUJUI') badgeClass = "bg-emerald-100 text-emerald-700 border-emerald-200";
                if (item.status === 'DITOLAK') badgeClass = "bg-rose-100 text-rose-700 border-rose-200";
                if (item.status === 'SELESAI') badgeClass = "bg-slate-100 text-slate-700 border-slate-200";
                if (item.status === 'DIBATALKAN') badgeClass = "bg-slate-100 text-slate-500 border-slate-300";

                let actionButtons = `
                    <button onclick="showDetailModalById(${item.id})" class="p-1 text-blue-600 hover:bg-blue-50 rounded" title="Lihat Detail">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                `;

                if (item.status === 'PENDING') {
                    actionButtons += `
                        <button onclick="handleBatalPendingActivePermit()" class="p-1 text-rose-600 hover:bg-rose-50 rounded ml-1" title="Batalkan Pengajuan Izin Ini">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                        </button>
                    `;
                }

                if (mobileList) {
                    const card = document.createElement('div');
                    card.className = "p-3.5 space-y-2 text-xs";
                    card.innerHTML = `
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 truncate">${item.alasan}</div>
                                <div class="text-[11px] text-slate-400 font-medium mt-0.5">${item.tanggal} • ${item.jamKeluar} - ${item.jamKembali} WIB</div>
                            </div>
                            <span class="shrink-0 inline-block px-2 py-0.5 text-[10px] font-bold rounded-md border ${badgeClass}">
                                ${item.status}
                            </span>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <button onclick="showDetailModalById(${item.id})" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-bold">Detail</button>
                            ${item.status === 'PENDING' ? `<button onclick="handleBatalPendingActivePermit()" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg text-[11px] font-bold">Batalkan</button>` : ''}
                        </div>
                    `;
                    mobileList.appendChild(card);
                }

                if (riwayatMobileList) {
                    const rCard = document.createElement('div');
                    rCard.className = "p-3.5 flex items-center justify-between gap-3 text-xs";
                    rCard.innerHTML = `
                        <div class="min-w-0">
                            <div class="font-bold text-slate-800 truncate">${item.alasan}</div>
                            <div class="text-[11px] text-slate-400 font-medium mt-0.5">${item.tanggal} • ${item.jamKeluar} - ${item.jamKembali} WIB</div>
                        </div>
                        <span class="shrink-0 inline-block px-2 py-0.5 text-[10px] font-bold rounded-md border ${badgeClass}">
                            ${item.status}
                        </span>
                    `;
                    riwayatMobileList.appendChild(rCard);
                }

                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50/70 transition-colors";
                tr.innerHTML = `
                    <td class="py-4 px-5 font-semibold">${item.tanggal}</td>
                    <td class="py-4 px-5 font-bold text-slate-800">${item.alasan}</td>
                    <td class="py-4 px-5 font-semibold text-slate-600">${item.jamKeluar}</td>
                    <td class="py-4 px-5 text-center">
                        <span class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-md border ${badgeClass}">
                            ${item.status}
                        </span>
                    </td>
                    <td class="py-4 px-5 text-center flex items-center justify-center">
                        ${actionButtons}
                    </td>
                `;
                if (tbody) tbody.appendChild(tr);

                if (riwayatTbody) {
                    const trRiwayat = document.createElement('tr');
                    trRiwayat.innerHTML = `
                        <td class="py-4 px-5 font-semibold">${item.tanggal}</td>
                        <td class="py-4 px-5 font-bold text-slate-800">${item.alasan}</td>
                        <td class="py-4 px-5 font-semibold text-slate-600">${item.jamKeluar}</td>
                        <td class="py-4 px-5 font-semibold text-slate-600">${item.jamKembali}</td>
                        <td class="py-4 px-5 text-center">
                            <span class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-md border ${badgeClass}">
                                ${item.status}
                            </span>
                        </td>
                    `;
                    riwayatTbody.appendChild(trRiwayat);
                }
            });
            lucide.createIcons();
        }

        // Render Calendar Grid (dengan titik putih penanda tanggal hari ini yang berpindah otomatis setiap hari)
        function renderCalendarGrid() {
            const cellsContainer = document.getElementById('calendar-grid-cells');
            const titleEl = document.getElementById('calendar-month-year-title');
            const monthSelect = document.getElementById('calendar-select-month');
            const yearSelect = document.getElementById('calendar-select-year');

            if (!cellsContainer) return;

            const { dateStr: todayDateStr } = getJakartaNowParts();

            if (yearSelect && ![...yearSelect.options].some(o => parseInt(o.value, 10) === calCurrentYear)) {
                const opt = document.createElement('option');
                opt.value = String(calCurrentYear);
                opt.textContent = String(calCurrentYear);
                yearSelect.appendChild(opt);
            }

            if (titleEl) titleEl.textContent = `${monthNamesIndo[calCurrentMonth]} ${calCurrentYear}`;
            if (monthSelect) monthSelect.value = calCurrentMonth;
            if (yearSelect) yearSelect.value = calCurrentYear;

            cellsContainer.innerHTML = '';

            const firstDay = new Date(calCurrentYear, calCurrentMonth, 1).getDay();
            const daysInMonth = new Date(calCurrentYear, calCurrentMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = "bg-slate-50/40 rounded-xl sm:rounded-2xl min-h-[58px] sm:min-h-[95px] p-1 sm:p-2 opacity-40";
                cellsContainer.appendChild(emptyCell);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${calCurrentYear}-${String(calCurrentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const dayRequests = masterArchiveDatabase.filter(r => r.tanggal === dateStr);
                const isToday = dateStr === todayDateStr;

                const cell = document.createElement('div');
                let borderClass = "border border-slate-200/80 bg-white hover:border-blue-400 hover:shadow-md";

                if (isToday && dayRequests.length > 0) {
                    borderClass = "border-2 border-blue-600 ring-2 ring-blue-500/30 bg-blue-50/40 hover:bg-blue-50/70 shadow-md";
                } else if (isToday) {
                    borderClass = "border-2 border-blue-600 ring-2 ring-blue-500/30 bg-blue-50/20 hover:border-blue-700 shadow-sm";
                } else if (dayRequests.length > 0) {
                    borderClass = "border-2 border-blue-400 bg-blue-50/20 hover:bg-blue-50/50 shadow-sm";
                }

                cell.className = `${borderClass} rounded-xl sm:rounded-2xl min-h-[58px] sm:min-h-[95px] p-1 sm:p-2.5 flex flex-col justify-between cursor-pointer transition-all relative group`;
                if (isToday) cell.title = "Hari Ini";
                cell.onclick = () => openCalendarDayDetailModal(dateStr, dayRequests);

                let badgesMarkup = '';
                if (dayRequests.length > 0) {
                    badgesMarkup = `<span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-extrabold bg-blue-600 text-white shadow-sm">${dayRequests.length}<span class="hidden sm:inline"> Siswa</span></span>`;
                }

                let studentsListPreviewMarkup = '';
                if (dayRequests.length > 0) {
                    const top2 = dayRequests.slice(0, 2);
                    top2.forEach(req => {
                        let pillClass = "bg-amber-100 text-amber-700 border-amber-200";
                        if (req.status === 'DISETUJUI') pillClass = "bg-emerald-100 text-emerald-700 border-emerald-200";
                        if (req.status === 'DITOLAK') pillClass = "bg-rose-100 text-rose-700 border-rose-200";
                        if (req.status === 'SELESAI') pillClass = "bg-slate-100 text-slate-700 border-slate-200";

                        studentsListPreviewMarkup += `
                            <div class="hidden sm:flex truncate text-[10px] font-bold px-1.5 py-0.5 rounded border ${pillClass} leading-tight mb-1 items-center justify-between">
                                <span class="truncate">${req.nama.split(' ')[0]}</span>
                                <span class="text-[9px] opacity-80 ml-1 font-semibold">${req.jamKeluar}</span>
                            </div>
                        `;
                    });

                    if (dayRequests.length > 2) {
                        studentsListPreviewMarkup += `
                            <div class="hidden sm:block text-[9px] font-extrabold text-blue-600 text-center">
                                +${dayRequests.length - 2} siswa lagi
                            </div>
                        `;
                    }
                }

                const dayNumberMarkup = isToday
                    ? `<span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-blue-600 text-white font-black text-[11px] sm:text-xs shadow-sm" title="Hari Ini">
                            <span>${day}</span>
                            <span class="w-1.5 h-1.5 rounded-full inline-block shrink-0" style="background-color: #ffffff !important;"></span>
                       </span>`
                    : `<span class="font-extrabold text-[11px] sm:text-xs ${dayRequests.length > 0 ? 'text-blue-700 font-black sm:text-sm' : 'text-slate-700'}">${day}</span>`;

                cell.innerHTML = `
                    <div class="flex items-center justify-between gap-0.5 mb-1">
                        ${dayNumberMarkup}
                        ${badgesMarkup}
                    </div>
                    <div class="flex-1 flex flex-col justify-end">
                        ${studentsListPreviewMarkup}
                    </div>
                `;

                cellsContainer.appendChild(cell);
            }
        }

        function changeCalendarMonth(delta) {
            calCurrentMonth += delta;
            if (calCurrentMonth > 11) {
                calCurrentMonth = 0;
                calCurrentYear += 1;
            } else if (calCurrentMonth < 0) {
                calCurrentMonth = 11;
                calCurrentYear -= 1;
            }
            renderCalendarGrid();
        }

        function onCalendarSelectChange() {
            calCurrentMonth = parseInt(document.getElementById('calendar-select-month').value);
            calCurrentYear = parseInt(document.getElementById('calendar-select-year').value);
            renderCalendarGrid();
        }

        function jumpToCalendarToday() {
            const now = getJakartaNowParts();
            calCurrentMonth = now.monthIndex;
            calCurrentYear = now.year;
            const yearSelect = document.getElementById('calendar-select-year');
            if (yearSelect && ![...yearSelect.options].some(o => parseInt(o.value, 10) === now.year)) {
                const opt = document.createElement('option');
                opt.value = String(now.year);
                opt.textContent = String(now.year);
                yearSelect.appendChild(opt);
            }
            renderCalendarGrid();
            showToast('info', 'Kalender', `Melompat ke bulan ini (${monthNamesIndo[now.monthIndex]} ${now.year}).`);
        }

        function openCalendarDayDetailModal(dateStr, requests) {
            const modal = document.getElementById('modal-calendar-day-detail');
            const title = document.getElementById('modal-cal-date-title');
            const sub = document.getElementById('modal-cal-date-sub');
            const container = document.getElementById('modal-cal-students-list');

            const parts = dateStr.split('-');
            const dayNum = parseInt(parts[2]);
            const monthNum = parseInt(parts[1]) - 1;
            const yearNum = parts[0];
            const formattedDateStr = `${dayNum} ${monthNamesIndo[monthNum]} ${yearNum}`;

            if (title) title.textContent = `Rekap Izin Siswa - Tanggal ${formattedDateStr}`;
            if (sub) sub.textContent = `Tercatat ${requests.length} Siswa Mengajukan Izin Keluar Sekolah`;

            if (container) {
                container.innerHTML = '';
                if (requests.length === 0) {
                    container.innerHTML = `
                        <div class="p-6 text-center text-slate-400 font-medium bg-slate-50 rounded-2xl border border-slate-100">
                            <i data-lucide="info" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                            Tidak ada perizinan keluar siswa pada tanggal ${formattedDateStr}.
                        </div>
                    `;
                } else {
                    requests.forEach((req, idx) => {
                        let statusPill = `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200">PENDING</span>`;
                        if (req.status === 'DISETUJUI') statusPill = `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">DISETUJUI</span>`;
                        if (req.status === 'DITOLAK') statusPill = `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-rose-100 text-rose-700 border border-rose-200">DITOLAK</span>`;
                        if (req.status === 'SELESAI') statusPill = `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200">SELESAI</span>`;

                        const div = document.createElement('div');
                        div.className = "p-3.5 bg-slate-50/80 rounded-2xl border border-slate-200/80 flex items-center justify-between gap-3 hover:bg-slate-100/80 transition-colors text-xs";
                        div.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-extrabold flex items-center justify-center text-xs shrink-0">
                                    ${idx + 1}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm leading-tight">${req.nama}</h4>
                                    <p class="text-slate-500 font-semibold text-[11px] mt-0.5">${req.kelas} • Alasan: <span class="text-slate-700">${req.alasan}</span></p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="mb-1">${statusPill}</div>
                                <div class="text-[10px] text-slate-400 font-semibold">Jam: ${req.jamKeluar} - ${req.jamKembali}</div>
                            </div>
                        `;
                        container.appendChild(div);
                    });
                }
            }

            if (modal) modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeCalendarDayModal() {
            const modal = document.getElementById('modal-calendar-day-detail');
            if (modal) modal.classList.add('hidden');
        }

        function setLaporanViewMode(mode) {
            const calContainer = document.getElementById('container-laporan-calendar');
            const tableContainer = document.getElementById('container-laporan-table');
            const btnCal = document.getElementById('btn-view-calendar');
            const btnTable = document.getElementById('btn-view-table');

            if (mode === 'calendar') {
                if (calContainer) calContainer.classList.remove('hidden');
                if (tableContainer) tableContainer.classList.add('hidden');

                if (btnCal) btnCal.className = "px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-sm transition-all flex items-center space-x-1.5 font-bold";
                if (btnTable) btnTable.className = "px-3 py-1.5 rounded-lg text-slate-600 transition-all flex items-center space-x-1.5 font-semibold";
                renderCalendarGrid();
            } else {
                if (tableContainer) tableContainer.classList.remove('hidden');
                if (calContainer) calContainer.classList.add('hidden');

                if (btnTable) btnTable.className = "px-3 py-1.5 rounded-lg bg-white text-blue-600 shadow-sm transition-all flex items-center space-x-1.5 font-bold";
                if (btnCal) btnCal.className = "px-3 py-1.5 rounded-lg text-slate-600 transition-all flex items-center space-x-1.5 font-semibold";
                renderLaporanTable();
            }
        }

        function renderLaporanTable() {
            const sortedData = getSortedMasterDatabase();
            const tbody = document.getElementById('laporan-table-body');
            const countBadge = document.getElementById('laporan-row-count-badge');

            if (countBadge) countBadge.textContent = `Menampilkan ${sortedData.length} Data Perizinan (Urut Terbaru)`;

            const total = sortedData.length;
            const disetujui = sortedData.filter(d => d.status === 'DISETUJUI').length;
            const ditolak = sortedData.filter(d => d.status === 'DITOLAK').length;
            const selesai = sortedData.filter(d => d.status === 'SELESAI').length;

            const statTotal = document.getElementById('rekap-stat-total');
            const statDisetujui = document.getElementById('rekap-stat-disetujui');
            const statDitolak = document.getElementById('rekap-stat-ditolak');
            const statSelesai = document.getElementById('rekap-stat-selesai');

            if (statTotal) statTotal.textContent = total;
            if (statDisetujui) statDisetujui.textContent = disetujui;
            if (statDitolak) statDitolak.textContent = ditolak;
            if (statSelesai) statSelesai.textContent = selesai;

            const mobileList = document.getElementById('laporan-mobile-list');
            if (mobileList) mobileList.innerHTML = '';

            if (tbody) {
                tbody.innerHTML = '';
                sortedData.forEach((item, index) => {
                    const isLate = isPermitTerlambat(item);
                    let badgeClass = "bg-amber-100 text-amber-700 border-amber-200";
                    if (item.status === 'DISETUJUI') badgeClass = "bg-emerald-100 text-emerald-700 border-emerald-200";
                    if (item.status === 'DITOLAK') badgeClass = "bg-rose-100 text-rose-700 border-rose-200";
                    if (item.status === 'SELESAI') badgeClass = "bg-slate-100 text-slate-700 border-slate-200";
                    if (item.status === 'DIBATALKAN') badgeClass = "bg-slate-100 text-slate-500 border-slate-300";

                    const statusBadgeHtml = isLate
                        ? `<span class="inline-block px-2.5 py-1 text-[11px] font-extrabold rounded-md bg-rose-600 text-white">TERLAMBAT</span>`
                        : `<span class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-md border ${badgeClass}">${item.status}</span>`;

                    if (mobileList) {
                        const card = document.createElement('div');
                        card.className = isLate ? "p-3.5 bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card space-y-1.5 text-xs" : "p-3.5 space-y-1.5 text-xs";
                        card.innerHTML = `
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-extrabold ${isLate ? 'text-rose-900' : 'text-slate-800'} truncate">${item.nama} <span class="font-semibold text-slate-400">(${item.kelas})</span></div>
                                    <div class="text-[11px] text-slate-600 font-medium">${item.alasan}</div>
                                </div>
                                ${statusBadgeHtml}
                            </div>
                            <div class="text-[11px] text-slate-500 font-semibold">${item.tanggal} • ${item.jamKeluar} - ${item.jamKembali} WIB</div>
                        `;
                        mobileList.appendChild(card);
                    }

                    const tr = document.createElement('tr');
                    tr.className = isLate
                        ? "bg-rose-50/90 hover:bg-rose-100/80 border-l-4 border-l-rose-600 terlambat-row transition-colors"
                        : "hover:bg-slate-50/70 transition-colors";
                    tr.innerHTML = `
                        <td class="py-3.5 px-5 text-center text-slate-400 font-semibold">${index + 1}</td>
                        <td class="py-3.5 px-5 font-bold text-slate-800">${item.tanggal}</td>
                        <td class="py-3.5 px-5 font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</td>
                        <td class="py-3.5 px-5 font-semibold text-slate-600">${item.kelas}</td>
                        <td class="py-3.5 px-5 text-slate-700">${item.alasan}</td>
                        <td class="py-3.5 px-5 font-semibold text-slate-700">${item.jamKeluar} WIB</td>
                        <td class="py-3.5 px-5 font-semibold ${isLate ? 'text-rose-600 font-extrabold' : 'text-slate-700'}">${item.jamKembali} WIB</td>
                        <td class="py-3.5 px-5 text-center">${statusBadgeHtml}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }
            lucide.createIcons();
        }

        // Render Guru Piket Tables + Mobile Cards (tanpa geser kanan-kiri di HP)
        function renderGuruTables() {
            const sortedData = getSortedMasterDatabase();
            const pendingRequests = sortedData.filter(item => item.status === 'PENDING');
            const approvedRequests = sortedData.filter(item => item.status === 'DISETUJUI');
            const lateCount = approvedRequests.filter(item => isPermitTerlambat(item)).length;

            const pendingBadge = document.getElementById('guru-pending-badge-count');
            if (pendingBadge) pendingBadge.textContent = `${pendingRequests.length} Permohonan Menunggu`;
            renderGateAlertBanners('guru');

            const pendingTbody = document.getElementById('guru-pending-table-body');
            const pendingMobile = document.getElementById('guru-pending-mobile-list');
            if (pendingMobile) pendingMobile.innerHTML = '';
            if (pendingTbody) {
                pendingTbody.innerHTML = '';
                if (pendingRequests.length === 0) {
                    pendingTbody.innerHTML = `
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 font-medium">
                                <i data-lucide="check-circle-2" class="w-8 h-8 text-emerald-500 mx-auto mb-2 opacity-60"></i>
                                Semua permohonan perizinan telah diproses! Tidak ada pending saat ini.
                            </td>
                        </tr>
                    `;
                    if (pendingMobile) {
                        pendingMobile.innerHTML = `
                            <div class="p-6 text-center text-xs text-slate-400 font-medium">
                                <i data-lucide="check-circle-2" class="w-7 h-7 text-emerald-500 mx-auto mb-1.5 opacity-70"></i>
                                Semua permohonan telah diproses! Tidak ada antrean PENDING.
                            </div>
                        `;
                    }
                } else {
                    pendingRequests.forEach(item => {
                        if (pendingMobile) {
                            const card = document.createElement('div');
                            card.className = "p-4 space-y-3 text-xs";
                            card.innerHTML = `
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-sm text-slate-800">${item.nama}</div>
                                        <div class="text-[11px] font-semibold text-slate-500">${item.kelas} • ${item.tanggal}</div>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-md bg-amber-100 text-amber-700 border border-amber-200 text-[10px] font-bold">PENDING</span>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-200/70 grid grid-cols-2 gap-2 text-[11px]">
                                    <div>
                                        <span class="text-slate-400 block">Alasan:</span>
                                        <span class="font-bold text-slate-700">${item.alasan}</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Waktu Izin:</span>
                                        <span class="font-bold text-slate-700">${item.jamKeluar} - ${item.jamKembali}</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <button onclick="guruSetujuiIzin(${item.id})" class="py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-sm text-xs">
                                        Setujui
                                    </button>
                                    <button onclick="guruTolakIzin(${item.id})" class="py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl shadow-sm text-xs">
                                        Tolak
                                    </button>
                                </div>
                            `;
                            pendingMobile.appendChild(card);
                        }

                        const tr = document.createElement('tr');
                        tr.className = "hover:bg-slate-50/70 transition-colors";
                        tr.innerHTML = `
                            <td class="py-4 px-5 font-bold text-slate-800">${item.nama}</td>
                            <td class="py-4 px-5 font-semibold text-slate-600">${item.kelas}</td>
                            <td class="py-4 px-5 text-slate-700">${item.alasan}</td>
                            <td class="py-4 px-5 font-semibold text-slate-700">${item.jamKeluar} - ${item.jamKembali}</td>
                            <td class="py-4 px-5 text-center space-x-2">
                                <button onclick="guruSetujuiIzin(${item.id})" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-sm transition-all text-xs">
                                    Setujui
                                </button>
                                <button onclick="guruTolakIzin(${item.id})" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg shadow-sm transition-all text-xs">
                                    Tolak
                                </button>
                            </td>
                        `;
                        pendingTbody.appendChild(tr);
                    });
                }
            }

            const aktifBadge = document.getElementById('guru-aktif-badge-count');
            const terlambatBadge = document.getElementById('guru-terlambat-badge-count');
            if (aktifBadge) aktifBadge.textContent = `${approvedRequests.length} Siswa Di Luar`;
            if (terlambatBadge) {
                if (lateCount > 0) {
                    terlambatBadge.classList.remove('hidden');
                    terlambatBadge.textContent = `${lateCount} TERLAMBAT`;
                } else {
                    terlambatBadge.classList.add('hidden');
                }
            }

            const aktifTbody = document.getElementById('guru-aktif-table-body');
            const aktifMobile = document.getElementById('guru-aktif-mobile-list');
            if (aktifMobile) aktifMobile.innerHTML = '';
            if (aktifTbody) {
                aktifTbody.innerHTML = '';
                if (approvedRequests.length === 0) {
                    aktifTbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 font-medium">
                                Tidak ada siswa yang sedang di luar sekolah saat ini.
                            </td>
                        </tr>
                    `;
                    if (aktifMobile) {
                        aktifMobile.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Tidak ada siswa yang sedang di luar sekolah saat ini.</div>`;
                    }
                } else {
                    approvedRequests.forEach(item => {
                        const isLate = isPermitTerlambat(item);
                        const atGateBadge = item.sudahDiGerbang
                            ? `<span class="inline-block px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-blue-600 text-white shadow-sm animate-pulse">DI DEPAN GERBANG • ${escapeHtml(item.waktuLaporGerbang || '-')} WIB</span>`
                            : '';
                        const statusMarkup = isLate
                            ? `<div class="flex flex-col items-end md:items-center gap-0.5">
                                    <span class="inline-block px-2.5 py-0.5 text-[10px] sm:text-[11px] font-extrabold rounded-md bg-rose-600 text-white shadow-sm">TERLAMBAT</span>
                                    <span class="text-[10px] font-bold text-rose-700">DISETUJUI</span>
                                    ${atGateBadge}
                               </div>`
                            : `<div class="flex flex-col items-end md:items-center gap-1">
                                    <span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">DISETUJUI</span>
                                    ${atGateBadge}
                               </div>`;

                        if (aktifMobile) {
                            const card = document.createElement('div');
                            card.className = isLate
                                ? "p-4 space-y-3 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card"
                                : "p-4 space-y-3 text-xs";
                            card.innerHTML = `
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-sm ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</div>
                                        <div class="text-[11px] font-semibold ${isLate ? 'text-rose-700' : 'text-slate-500'}">${item.kelas} • ${item.alasan}</div>
                                    </div>
                                    <div class="shrink-0">${statusMarkup}</div>
                                </div>
                                <div class="bg-white/70 rounded-xl p-2.5 border ${isLate ? 'border-rose-200' : 'border-slate-200/70'} grid grid-cols-2 gap-2 text-[11px]">
                                    <div>
                                        <span class="text-slate-400 block">Jam Keluar:</span>
                                        <span class="font-bold text-slate-700">${item.jamKeluar} WIB</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Batas Kembali:</span>
                                        <span class="font-extrabold ${isLate ? 'text-rose-600' : 'text-slate-700'}">${item.jamKembali} (${item.tanggal})</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <button onclick="konfirmasiTibaPetugas(${item.id})" class="col-span-2 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-sm">
                                        Konfirmasi Kembali
                                    </button>
                                    <button onclick="openBypassModal(${item.id})" class="py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs shadow-sm">
                                        Bypass
                                    </button>
                                </div>
                            `;
                            aktifMobile.appendChild(card);
                        }

                        const tr = document.createElement('tr');
                        tr.className = isLate
                            ? "bg-rose-50/90 hover:bg-rose-100/80 border-l-4 border-l-rose-600 terlambat-row transition-colors"
                            : "hover:bg-slate-50/70 transition-colors";

                        tr.innerHTML = `
                            <td class="py-4 px-5 font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</td>
                            <td class="py-4 px-5 font-semibold ${isLate ? 'text-rose-800' : 'text-slate-600'}">${item.kelas}</td>
                            <td class="py-4 px-5 ${isLate ? 'text-rose-800' : 'text-slate-700'}">${item.alasan}</td>
                            <td class="py-4 px-5 font-semibold text-slate-700">${item.jamKeluar}</td>
                            <td class="py-4 px-5 font-extrabold ${isLate ? 'text-rose-600' : 'text-slate-700'}">${item.jamKembali} (${item.tanggal})</td>
                            <td class="py-4 px-5 text-center">${statusMarkup}</td>
                            <td class="py-4 px-5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="konfirmasiTibaPetugas(${item.id})" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs shadow-sm transition-all">
                                        Konfirmasi Kembali
                                    </button>
                                    <button onclick="openBypassModal(${item.id})" class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg text-xs shadow-sm transition-all" title="Bypass Manual">
                                        Bypass
                                    </button>
                                </div>
                            </td>
                        `;
                        aktifTbody.appendChild(tr);
                    });
                }
            }

            lucide.createIcons();
        }

        // Render Guru Piket Riwayat Persetujuan, Penolakan & Bypass
        function renderGuruRiwayat() {
            const sortedData = getSortedMasterDatabase();
            const historyItems = sortedData.filter(item => item.status !== 'PENDING');

            const filtered = historyItems.filter(item => {
                if (guruRiwayatFilter === 'ALL') return true;
                if (guruRiwayatFilter === 'BYPASS') return Boolean(item.isBypass);
                return item.status === guruRiwayatFilter;
            });

            const badge = document.getElementById('guru-riwayat-count-badge');
            if (badge) badge.textContent = `${filtered.length} Data`;

            const tbody = document.getElementById('guru-riwayat-table-body');
            const mobileList = document.getElementById('guru-riwayat-mobile-list');
            if (mobileList) mobileList.innerHTML = '';
            if (tbody) tbody.innerHTML = '';

            if (filtered.length === 0) {
                if (tbody) tbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-slate-400 font-medium">Belum ada data riwayat sesuai filter.</td></tr>`;
                if (mobileList) mobileList.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Belum ada data riwayat sesuai filter.</div>`;
                lucide.createIcons();
                return;
            }

            filtered.forEach(item => {
                const isLate = isPermitTerlambat(item);
                let badgeClass = "bg-slate-100 text-slate-700 border-slate-200";
                if (item.status === 'DISETUJUI') badgeClass = "bg-emerald-100 text-emerald-700 border-emerald-200";
                if (item.status === 'DITOLAK') badgeClass = "bg-rose-100 text-rose-700 border-rose-200";
                if (item.status === 'DIBATALKAN') badgeClass = "bg-slate-100 text-slate-500 border-slate-300";

                const statusHtml = isLate
                    ? `<span class="inline-block px-2 py-0.5 text-[10px] sm:text-[11px] font-extrabold rounded-md bg-rose-600 text-white">TERLAMBAT</span>`
                    : `<span class="inline-block px-2 py-0.5 text-[10px] sm:text-[11px] font-bold rounded-md border ${badgeClass}">${item.status}</span>`;

                const bypassBadge = item.isBypass
                    ? `<span class="inline-block px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                    : '';

                const konfirmasiInfo = item.status === 'SELESAI'
                    ? `${item.jamKembaliAktual ? item.jamKembaliAktual + ' WIB • ' : ''}${item.dikonfirmasiOleh || 'Petugas'}${item.catatanBypass ? '<div class="text-[10px] text-amber-700 mt-0.5">' + item.catatanBypass + '</div>' : ''}`
                    : (item.status === 'DITOLAK' ? 'Ditolak oleh Guru Piket' : '-');

                if (mobileList) {
                    const card = document.createElement('div');
                    card.className = isLate
                        ? "p-4 space-y-2 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card"
                        : "p-4 space-y-2 text-xs";
                    card.innerHTML = `
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-extrabold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama} <span class="text-slate-400 font-semibold">(${item.kelas})</span></div>
                                <div class="text-[11px] text-slate-500 font-medium">${item.tanggal} • ${item.alasan} (${item.jamKeluar} - ${item.jamKembali})</div>
                            </div>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                ${statusHtml}
                                ${bypassBadge}
                            </div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-2.5 border border-slate-200/70 text-[11px] space-y-1">
                            <div><span class="text-slate-400">Diproses Guru:</span> <b>${item.guruPiket || '-'}</b></div>
                            <div><span class="text-slate-400">Kepulangan:</span> <span class="text-slate-700 font-semibold">${konfirmasiInfo}</span></div>
                        </div>
                    `;
                    mobileList.appendChild(card);
                }

                if (tbody) {
                    const tr = document.createElement('tr');
                    tr.className = isLate
                        ? "bg-rose-50/90 hover:bg-rose-100/80 border-l-4 border-l-rose-600 terlambat-row transition-colors"
                        : "hover:bg-slate-50/70 transition-colors";
                    tr.innerHTML = `
                        <td class="py-3.5 px-5 font-semibold">${item.tanggal}</td>
                        <td class="py-3.5 px-5"><div class="font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</div><div class="text-[11px] text-slate-400">${item.kelas}</div></td>
                        <td class="py-3.5 px-5"><div class="font-semibold text-slate-700">${item.alasan}</div><div class="text-[11px] text-slate-400">${item.jamKeluar} - ${item.jamKembali} WIB</div></td>
                        <td class="py-3.5 px-5 font-semibold text-slate-700">${item.guruPiket || '-'}</td>
                        <td class="py-3.5 px-5 text-slate-600"><div class="flex items-center gap-1.5 flex-wrap">${bypassBadge}<span>${konfirmasiInfo}</span></div></td>
                        <td class="py-3.5 px-5 text-center">${statusHtml}</td>
                    `;
                    tbody.appendChild(tr);
                }
            });

            lucide.createIcons();
        }

        // Render Satpam Gerbang Tables + Mobile Cards
        function renderSatpamTables() {
            const sortedData = getSortedMasterDatabase();
            const approvedRequests = sortedData.filter(item => item.status === 'DISETUJUI');
            const completedRequests = sortedData.filter(item => item.status === 'SELESAI');
            const lateCount = approvedRequests.filter(item => isPermitTerlambat(item)).length;

            const aktifBadge = document.getElementById('satpam-aktif-badge-count');
            const terlambatBadge = document.getElementById('satpam-terlambat-badge-count');
            if (aktifBadge) aktifBadge.textContent = `${approvedRequests.length} Siswa Di Luar`;
            renderGateAlertBanners('satpam');
            if (terlambatBadge) {
                if (lateCount > 0) {
                    terlambatBadge.classList.remove('hidden');
                    terlambatBadge.textContent = `${lateCount} TERLAMBAT`;
                } else {
                    terlambatBadge.classList.add('hidden');
                }
            }

            const aktifTbody = document.getElementById('satpam-aktif-table-body');
            const aktifMobile = document.getElementById('satpam-aktif-mobile-list');
            if (aktifMobile) aktifMobile.innerHTML = '';
            if (aktifTbody) {
                aktifTbody.innerHTML = '';
                if (approvedRequests.length === 0) {
                    aktifTbody.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-slate-400 font-medium">Tidak ada siswa di luar sekolah saat ini.</td></tr>`;
                    if (aktifMobile) aktifMobile.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Tidak ada siswa di luar sekolah saat ini.</div>`;
                } else {
                    approvedRequests.forEach(item => {
                        const isLate = isPermitTerlambat(item);
                        const atGateBadge = item.sudahDiGerbang
                            ? `<span class="inline-block px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-blue-600 text-white shadow-sm animate-pulse">DI DEPAN GERBANG • ${escapeHtml(item.waktuLaporGerbang || '-')} WIB</span>`
                            : '';
                        const statusMarkup = isLate
                            ? `<div class="flex flex-col items-end md:items-center gap-0.5">
                                    <span class="inline-block px-2.5 py-0.5 text-[10px] sm:text-[11px] font-extrabold rounded-md bg-rose-600 text-white shadow-sm">TERLAMBAT</span>
                                    <span class="text-[10px] font-bold text-rose-700">DISETUJUI</span>
                                    ${atGateBadge}
                               </div>`
                            : `<div class="flex flex-col items-end md:items-center gap-1">
                                    <span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">DISETUJUI</span>
                                    ${atGateBadge}
                               </div>`;

                        if (aktifMobile) {
                            const card = document.createElement('div');
                            card.className = isLate
                                ? "p-4 space-y-3 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card"
                                : "p-4 space-y-3 text-xs";
                            card.innerHTML = `
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-sm ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</div>
                                        <div class="text-[11px] font-semibold ${isLate ? 'text-rose-700' : 'text-slate-500'}">${item.kelas} • ${item.alasan}</div>
                                    </div>
                                    <div class="shrink-0">${statusMarkup}</div>
                                </div>
                                <div class="bg-white/70 rounded-xl p-2.5 border ${isLate ? 'border-rose-200' : 'border-slate-200/70'} grid grid-cols-2 gap-2 text-[11px]">
                                    <div>
                                        <span class="text-slate-400 block">Jam Keluar:</span>
                                        <span class="font-bold text-slate-700">${item.jamKeluar} WIB</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Batas Kembali:</span>
                                        <span class="font-extrabold ${isLate ? 'text-rose-600' : 'text-slate-700'}">${item.jamKembali} (${item.tanggal})</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <button onclick="konfirmasiTibaPetugas(${item.id})" class="col-span-2 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs shadow-sm">
                                        Konfirmasi Kembali
                                    </button>
                                    <button onclick="openBypassModal(${item.id})" class="py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs shadow-sm">
                                        Bypass
                                    </button>
                                </div>
                            `;
                            aktifMobile.appendChild(card);
                        }

                        const tr = document.createElement('tr');
                        tr.className = isLate
                            ? "bg-rose-50/90 hover:bg-rose-100/80 border-l-4 border-l-rose-600 terlambat-row transition-colors"
                            : "hover:bg-slate-50/70 transition-colors";

                        tr.innerHTML = `
                            <td class="py-4 px-5 font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</td>
                            <td class="py-4 px-5 font-semibold text-slate-600">${item.kelas}</td>
                            <td class="py-4 px-5 text-slate-700">${item.alasan}</td>
                            <td class="py-4 px-5 font-semibold text-slate-700">${item.jamKeluar}</td>
                            <td class="py-4 px-5 font-extrabold ${isLate ? 'text-rose-600' : 'text-slate-700'}">${item.jamKembali} (${item.tanggal})</td>
                            <td class="py-4 px-5 text-center">${statusMarkup}</td>
                            <td class="py-4 px-5 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="konfirmasiTibaPetugas(${item.id})" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-xs shadow-sm transition-all">
                                        Konfirmasi Kembali
                                    </button>
                                    <button onclick="openBypassModal(${item.id})" class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg text-xs shadow-sm transition-all">
                                        Bypass
                                    </button>
                                </div>
                            </td>
                        `;
                        aktifTbody.appendChild(tr);
                    });
                }
            }

            const riwayatTbody = document.getElementById('satpam-riwayat-table-body');
            const riwayatMobile = document.getElementById('satpam-riwayat-mobile-list');
            const filteredCompleted = completedRequests.filter(item => {
                if (satpamRiwayatFilter === 'NORMAL') return !item.isBypass;
                if (satpamRiwayatFilter === 'BYPASS') return Boolean(item.isBypass);
                return true;
            });

            if (riwayatMobile) riwayatMobile.innerHTML = '';
            if (riwayatTbody) {
                riwayatTbody.innerHTML = '';
                if (filteredCompleted.length === 0) {
                    riwayatTbody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-slate-400 font-medium">Belum ada riwayat konfirmasi kepulangan sesuai filter.</td></tr>`;
                    if (riwayatMobile) riwayatMobile.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Belum ada riwayat konfirmasi kepulangan sesuai filter.</div>`;
                } else {
                    filteredCompleted.forEach(item => {
                        const bypassBadge = item.isBypass
                            ? `<span class="inline-block px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                            : `<span class="inline-block px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-50 text-blue-700 border border-blue-200">NORMAL</span>`;

                        if (riwayatMobile) {
                            const card = document.createElement('div');
                            card.className = "p-4 space-y-1.5 text-xs";
                            card.innerHTML = `
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-extrabold text-slate-800">${item.nama} <span class="font-semibold text-slate-400">(${item.kelas})</span></div>
                                    <div class="flex items-center gap-1.5 shrink-0">${bypassBadge}<span class="font-bold text-blue-700 text-[11px]">${item.jamKembaliAktual || '-'} WIB</span></div>
                                </div>
                                <div class="text-[11px] text-slate-500 font-medium">${item.tanggal} • Oleh: <b>${item.dikonfirmasiOleh || '-'}</b></div>
                                <div class="text-[11px] text-slate-600">${item.catatanBypass || (item.isBypass ? 'Bypass Manual' : 'Konfirmasi Normal')}</div>
                            `;
                            riwayatMobile.appendChild(card);
                        }

                        const tr = document.createElement('tr');
                        tr.className = "hover:bg-slate-50/70 transition-colors";
                        tr.innerHTML = `
                            <td class="py-3.5 px-5 font-semibold">${item.tanggal}</td>
                            <td class="py-3.5 px-5 font-bold text-slate-800">${item.nama}</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-600">${item.kelas}</td>
                            <td class="py-3.5 px-5 font-bold text-blue-700">${item.jamKembaliAktual || '-'} WIB</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-700">${item.dikonfirmasiOleh || '-'}</td>
                            <td class="py-3.5 px-5 text-slate-600"><div class="flex items-center gap-1.5 flex-wrap">${bypassBadge}<span>${item.catatanBypass || (item.isBypass ? 'Bypass Manual' : 'Konfirmasi Normal')}</span></div></td>
                        `;
                        riwayatTbody.appendChild(tr);
                    });
                }
            }
            lucide.createIcons();
        }

        // Render Admin Dashboard & Management Tables (dengan deteksi otomatis TERLAMBAT + Mobile Cards)
        function renderAdminDashboard() {
            const sortedData = getSortedMasterDatabase();
            const total = sortedData.length;
            const pending = sortedData.filter(d => d.status === 'PENDING').length;
            const disetujui = sortedData.filter(d => d.status === 'DISETUJUI').length;
            const terlambat = sortedData.filter(d => isPermitTerlambat(d)).length;
            const selesai = sortedData.filter(d => d.status === 'SELESAI').length;

            const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
            setVal('admin-stat-total', total);
            setVal('admin-stat-pending', pending);
            setVal('admin-stat-disetujui', disetujui);
            setVal('admin-stat-terlambat', terlambat);
            setVal('admin-stat-selesai', selesai);

            const alertPill = document.getElementById('admin-terlambat-alert-pill');
            if (alertPill) {
                if (terlambat > 0) {
                    alertPill.classList.remove('hidden');
                    alertPill.textContent = `${terlambat} Siswa Terlambat Kembali`;
                } else {
                    alertPill.classList.add('hidden');
                }
            }

            const filterVal = document.getElementById('admin-filter-status')?.value || '';
            const filtered = sortedData.filter(item => {
                if (!filterVal) return true;
                if (filterVal === 'TERLAMBAT') return isPermitTerlambat(item);
                return item.status === filterVal;
            });

            const tbody = document.getElementById('admin-monitoring-table-body');
            const mobileList = document.getElementById('admin-monitoring-mobile-list');
            if (mobileList) mobileList.innerHTML = '';
            if (tbody) {
                tbody.innerHTML = '';
                if (filtered.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="py-8 text-center text-slate-400 font-medium">Tidak ada data perizinan sesuai filter.</td></tr>`;
                    if (mobileList) mobileList.innerHTML = `<div class="p-6 text-center text-xs text-slate-400 font-medium">Tidak ada data perizinan sesuai filter.</div>`;
                } else {
                    filtered.forEach(item => {
                        const isLate = isPermitTerlambat(item);
                        let badgeHtml = `<span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md border bg-amber-100 text-amber-700 border-amber-200">${item.status}</span>`;
                        if (isLate) {
                            badgeHtml = `
                                <div class="flex flex-col items-end md:items-center gap-0.5">
                                    <span class="inline-block px-2.5 py-0.5 text-[10px] sm:text-[11px] font-extrabold rounded-md bg-rose-600 text-white shadow-sm">TERLAMBAT</span>
                                    <span class="text-[10px] font-bold text-rose-700">DISETUJUI</span>
                                </div>
                            `;
                        } else if (item.status === 'DISETUJUI') {
                            badgeHtml = `<span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md border bg-emerald-100 text-emerald-700 border-emerald-200">DISETUJUI</span>`;
                        } else if (item.status === 'DITOLAK') {
                            badgeHtml = `<span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md border bg-rose-100 text-rose-700 border-rose-200">DITOLAK</span>`;
                        } else if (item.status === 'SELESAI') {
                            badgeHtml = `<span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md border bg-slate-100 text-slate-700 border-slate-200">SELESAI</span>`;
                        } else if (item.status === 'DIBATALKAN') {
                            badgeHtml = `<span class="inline-block px-2.5 py-1 text-[10px] sm:text-[11px] font-bold rounded-md border bg-slate-100 text-slate-500 border-slate-300">DIBATALKAN</span>`;
                        }

                        let actionHtml = `<button type="button" onclick="showDetailModalById(${item.id})" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-bold">Detail</button>`;

                        if (mobileList) {
                            const card = document.createElement('div');
                            card.className = isLate
                                ? "p-4 space-y-2.5 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card"
                                : "p-4 space-y-2.5 text-xs";
                            card.innerHTML = `
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-sm ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</div>
                                        <div class="text-[11px] text-slate-500 font-semibold">${item.kelas} • ${item.tanggal}</div>
                                    </div>
                                    <div class="shrink-0">${badgeHtml}</div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-slate-600 bg-white/70 px-3 py-2 rounded-xl border ${isLate ? 'border-rose-200' : 'border-slate-200/70'}">
                                    <span>Keluar: <b>${item.jamKeluar}</b></span>
                                    <span class="${isLate ? 'text-rose-600 font-extrabold' : ''}">Batas: <b>${item.jamKembali} WIB</b></span>
                                </div>
                                <div>${actionHtml}</div>
                            `;
                            mobileList.appendChild(card);
                        }

                        const tr = document.createElement('tr');
                        tr.className = isLate
                            ? "bg-rose-50/90 hover:bg-rose-100/80 border-l-4 border-l-rose-600 terlambat-row transition-colors"
                            : "hover:bg-slate-50/70 transition-colors";
                        tr.innerHTML = `
                            <td class="py-3.5 px-5 font-semibold">${item.tanggal}</td>
                            <td class="py-3.5 px-5 font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${item.nama}</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-600">${item.kelas}</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-700">${item.jamKeluar} WIB</td>
                            <td class="py-3.5 px-5 font-extrabold ${isLate ? 'text-rose-600' : 'text-slate-700'}">${item.jamKembali} WIB</td>
                            <td class="py-3.5 px-5 text-center">${badgeHtml}</td>
                            <td class="py-3.5 px-5 text-center">${actionHtml}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                }
            }
            lucide.createIcons();
        }

        function getAdminPermitBadge(item, compact = false) {
            const isLate = isPermitTerlambat(item);
            const padCls = compact ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-[11px]';
            if (isLate) {
                return `<span class="${padCls} font-extrabold rounded-md bg-rose-600 text-white">TERLAMBAT</span>`;
            }
            const statusClasses = {
                DISETUJUI: 'bg-emerald-100 text-emerald-700 border-emerald-200',
                DITOLAK: 'bg-rose-100 text-rose-700 border-rose-200',
                PENDING: 'bg-amber-100 text-amber-700 border-amber-200',
                DIBATALKAN: 'bg-slate-100 text-slate-500 border-slate-300',
            };
            const statusClass = statusClasses[item.status] || 'bg-slate-100 text-slate-700 border-slate-200';
            return `<span class="${padCls} font-bold rounded-md border ${statusClass}">${escapeHtml(item.status)}</span>`;
        }

        function renderAdminKelasSection() {
            const kelasGrid = document.getElementById('admin-kelas-grid');
            const detailTitle = document.getElementById('admin-kelas-detail-title');
            const detailSubtitle = document.getElementById('admin-kelas-detail-subtitle');
            const detailCount = document.getElementById('admin-kelas-detail-count');
            const mobileList = document.getElementById('admin-kelas-mobile-list');
            const tableBody = document.getElementById('admin-kelas-table-body');
            if (!kelasGrid) return;

            const menus = [
                { tingkat: '10', label: 'Kelas 10', romawi: 'X' },
                { tingkat: '11', label: 'Kelas 11', romawi: 'XI' },
                { tingkat: '12', label: 'Kelas 12', romawi: 'XII' },
            ];

            const grouped = { '10': [], '11': [], '12': [] };
            getSortedMasterDatabase().forEach(item => {
                const tingkat = getTingkatKelas(item.kelas);
                if (tingkat && grouped[tingkat]) {
                    grouped[tingkat].push(item);
                }
            });

            kelasGrid.innerHTML = menus.map(menu => {
                const items = grouped[menu.tingkat];
                const isActive = selectedAdminKelasTingkat === menu.tingkat;
                const registeredForTingkat = adminKelasList.filter(k => String(k.tingkat) === menu.tingkat).map(k => k.nama);
                const jurusanSet = new Set([
                    ...registeredForTingkat,
                    ...items.map(i => String(i.kelas || '').trim()).filter(Boolean),
                ]);
                const jurusanCount = jurusanSet.size;
                const cardClass = isActive
                    ? 'bg-white rounded-2xl p-4 sm:p-5 border-2 border-blue-600 ring-2 ring-blue-500/20 shadow-md flex items-center justify-between text-left transition-all cursor-pointer w-full'
                    : 'bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 hover:border-blue-300 hover:shadow-md shadow-sm flex items-center justify-between text-left transition-all cursor-pointer w-full';
                const badgeClass = isActive
                    ? 'px-3 py-1 rounded-xl bg-blue-600 text-white font-extrabold text-xs shrink-0'
                    : 'px-3 py-1 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs shrink-0';

                return `
                    <button type="button" onclick="selectAdminKelasTingkat('${menu.tingkat}')" class="${cardClass}" aria-pressed="${isActive}">
                        <div class="min-w-0 pr-3">
                            <div class="text-[11px] font-bold uppercase tracking-wider ${isActive ? 'text-blue-600' : 'text-slate-400'}">Tingkat ${menu.romawi}</div>
                            <div class="text-base sm:text-lg font-extrabold text-slate-800">${menu.label}</div>
                            <div class="text-[11px] text-slate-500 font-medium mt-0.5">${jurusanCount > 0 ? `${jurusanCount} jurusan terdaftar` : 'Semua jurusan'}</div>
                        </div>
                        <span class="${badgeClass}">${items.length} Izin</span>
                    </button>
                `;
            }).join('');

            const activeItems = grouped[selectedAdminKelasTingkat] || [];
            if (detailTitle) {
                detailTitle.textContent = `Daftar Izin Siswa - Kelas ${selectedAdminKelasTingkat}`;
            }
            if (detailSubtitle) {
                const registeredForActive = adminKelasList
                    .filter(k => String(k.tingkat) === selectedAdminKelasTingkat)
                    .map(k => k.nama);
                const jurusanList = [...new Set([
                    ...registeredForActive,
                    ...activeItems.map(i => String(i.kelas || '').trim()).filter(Boolean),
                ])];
                detailSubtitle.textContent = jurusanList.length > 0
                    ? `Menampilkan seluruh izin siswa kelas ${selectedAdminKelasTingkat} (${jurusanList.join(', ')}).`
                    : `Menampilkan seluruh izin siswa kelas ${selectedAdminKelasTingkat} dari berbagai jurusan.`;
            }
            if (detailCount) {
                detailCount.textContent = `${activeItems.length} Izin`;
            }

            if (mobileList) {
                mobileList.innerHTML = activeItems.length === 0
                    ? `<div class="p-6 text-center text-xs text-slate-400">Belum ada data izin siswa untuk Kelas ${selectedAdminKelasTingkat}.</div>`
                    : activeItems.map(item => {
                        const isLate = isPermitTerlambat(item);
                        const cardCls = isLate ? 'p-3.5 space-y-2 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card' : 'p-3.5 space-y-2 text-xs';
                        const bypassTag = item.isBypass
                            ? `<span class="px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                            : '';
                        return `
                            <div class="${cardCls}">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'} truncate">${escapeHtml(item.nama)}</div>
                                        <div class="text-[11px] text-slate-500 font-semibold">${escapeHtml(item.kelas)} • ${escapeHtml(item.tanggal)}</div>
                                    </div>
                                    <div class="flex flex-col items-end gap-1 shrink-0">${getAdminPermitBadge(item, true)}${bypassTag}</div>
                                </div>
                                <div class="text-[11px] text-slate-600">${escapeHtml(item.alasan)} • <b>${escapeHtml(item.jamKeluar)} - ${escapeHtml(item.jamKembali)} WIB</b></div>
                                <div class="flex justify-end">
                                    <button type="button" onclick="showDetailModalById(${item.id})" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-bold">Detail</button>
                                </div>
                            </div>
                        `;
                    }).join('');
            }

            if (tableBody) {
                tableBody.innerHTML = activeItems.length === 0
                    ? `<tr><td colspan="6" class="py-8 text-center text-slate-400">Belum ada data izin siswa untuk Kelas ${selectedAdminKelasTingkat}.</td></tr>`
                    : activeItems.map(item => {
                        const isLate = isPermitTerlambat(item);
                        const rowCls = isLate ? 'bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-row' : 'hover:bg-slate-50/70';
                        const bypassTag = item.isBypass
                            ? `<span class="ml-1 px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                            : '';
                        return `
                            <tr class="${rowCls}">
                                <td class="py-3.5 px-5 font-semibold">${escapeHtml(item.tanggal)}</td>
                                <td class="py-3.5 px-5">
                                    <div class="font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'}">${escapeHtml(item.nama)}</div>
                                    ${item.nisn ? `<div class="text-[11px] text-slate-400">NISN: ${escapeHtml(item.nisn)}</div>` : ''}
                                </td>
                                <td class="py-3.5 px-5"><span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-[11px]">${escapeHtml(item.kelas)}</span></td>
                                <td class="py-3.5 px-5">
                                    <div class="font-semibold text-slate-700">${escapeHtml(item.alasan)}</div>
                                    <div class="text-[11px] text-slate-500">${escapeHtml(item.jamKeluar)} - ${escapeHtml(item.jamKembali)} WIB</div>
                                </td>
                                <td class="py-3.5 px-5 text-center">${getAdminPermitBadge(item)}${bypassTag}</td>
                                <td class="py-3.5 px-5 text-center">
                                    <button type="button" onclick="showDetailModalById(${item.id})" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[11px] font-bold">Detail</button>
                                </td>
                            </tr>
                        `;
                    }).join('');
            }
        }

        function renderAdminManagementTables() {
            const siswaBody = document.getElementById('admin-users-siswa-body');
            const siswaMobile = document.getElementById('admin-users-siswa-mobile');
            const staffBody = document.getElementById('admin-users-staff-body');
            const staffMobile = document.getElementById('admin-users-staff-mobile');

            const siswaList = adminUsersList.filter(u => u.role === 'siswa');
            if (siswaMobile) {
                siswaMobile.innerHTML = siswaList.length === 0
                    ? `<div class="p-6 text-center text-xs text-slate-400">Belum ada data siswa.</div>`
                    : siswaList.map(u => `
                        <div class="p-3.5 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 truncate">${u.name}</div>
                                <div class="text-[11px] text-slate-400 truncate">${u.email}</div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-slate-700">${u.kelas || '-'}</div>
                                <div class="text-[10px] text-slate-400">${u.nisn_nip}</div>
                            </div>
                        </div>
                    `).join('');
            }
            if (siswaBody) {
                siswaBody.innerHTML = siswaList.length === 0
                    ? `<tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada data siswa.</td></tr>`
                    : siswaList.map(u => `
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5 font-bold text-slate-700">${u.nisn_nip}</td>
                            <td class="py-3.5 px-5 font-bold text-slate-800">${u.name}</td>
                            <td class="py-3.5 px-5 font-semibold text-slate-600">${u.kelas || '-'}</td>
                            <td class="py-3.5 px-5 text-slate-500">${u.email}</td>
                        </tr>
                    `).join('');
            }

            const staffList = adminUsersList.filter(u => u.role !== 'siswa');
            if (staffMobile) {
                staffMobile.innerHTML = staffList.length === 0
                    ? `<div class="p-6 text-center text-xs text-slate-400">Belum ada data petugas.</div>`
                    : staffList.map(u => `
                        <div class="p-3.5 flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 truncate">${u.name}</div>
                                <div class="text-[11px] text-slate-400 truncate">${u.nisn_nip} • ${u.email}</div>
                            </div>
                            <span class="shrink-0 px-2 py-0.5 rounded bg-blue-100 text-blue-700 font-bold uppercase text-[10px]">${u.role}</span>
                        </div>
                    `).join('');
            }
            if (staffBody) {
                staffBody.innerHTML = staffList.length === 0
                    ? `<tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada data petugas.</td></tr>`
                    : staffList.map(u => `
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5 font-bold text-slate-700">${u.nisn_nip}</td>
                            <td class="py-3.5 px-5 font-bold text-slate-800">${u.name}</td>
                            <td class="py-3.5 px-5"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 font-bold uppercase text-[10px]">${u.role}</span></td>
                            <td class="py-3.5 px-5 text-slate-500">${u.email}</td>
                        </tr>
                    `).join('');
            }

            renderAdminKelasSection();

            const adminLaporanBody = document.getElementById('admin-laporan-table-body');
            const adminLaporanMobile = document.getElementById('admin-laporan-mobile-list');
            const sorted = getSortedMasterDatabase().filter(item => {
                if (adminLaporanFilter === 'ALL') return true;
                if (adminLaporanFilter === 'BYPASS') return Boolean(item.isBypass);
                return item.status === adminLaporanFilter;
            });

            if (adminLaporanMobile) {
                adminLaporanMobile.innerHTML = sorted.length === 0
                    ? `<div class="p-6 text-center text-xs text-slate-400">Belum ada data laporan sesuai filter.</div>`
                    : sorted.map(item => {
                        const isLate = isPermitTerlambat(item);
                        const cardCls = isLate ? 'p-3.5 space-y-1.5 text-xs bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-card' : 'p-3.5 space-y-1.5 text-xs';
                        let statusClass = 'bg-slate-100 text-slate-700 border-slate-200';
                        if (item.status === 'DISETUJUI') statusClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                        if (item.status === 'DITOLAK') statusClass = 'bg-rose-100 text-rose-700 border-rose-200';
                        if (item.status === 'PENDING') statusClass = 'bg-amber-100 text-amber-700 border-amber-200';
                        const statusLabel = isLate
                            ? `<span class="px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-rose-600 text-white">TERLAMBAT</span>`
                            : `<span class="px-2 py-0.5 text-[10px] font-bold rounded-md border ${statusClass}">${item.status}</span>`;
                        const bypassTag = item.isBypass
                            ? `<span class="px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                            : '';
                        return `
                            <div class="${cardCls}">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold ${isLate ? 'text-rose-900' : 'text-slate-800'} truncate">${item.nama} <span class="text-slate-400 font-semibold">(${item.kelas})</span></div>
                                        <div class="text-[11px] text-slate-500">${item.tanggal} • ${item.jamKeluar} - ${item.jamKembali} WIB</div>
                                    </div>
                                    <div class="flex flex-col items-end gap-1 shrink-0">${statusLabel}${bypassTag}</div>
                                </div>
                                <div class="text-[11px] text-slate-600">Guru: <b>${item.guruPiket || '-'}</b> • Aktual: <b>${item.jamKembaliAktual ? item.jamKembaliAktual + ' WIB' : '-'}</b></div>
                                ${item.dikonfirmasiOleh ? `<div class="text-[11px] text-slate-500">Konfirmasi: ${item.dikonfirmasiOleh}${item.catatanBypass ? ' — ' + item.catatanBypass : ''}</div>` : ''}
                            </div>
                        `;
                    }).join('');
            }

            if (adminLaporanBody) {
                adminLaporanBody.innerHTML = sorted.length === 0
                    ? `<tr><td colspan="7" class="py-8 text-center text-slate-400">Belum ada data laporan sesuai filter.</td></tr>`
                    : sorted.map(item => {
                        const isLate = isPermitTerlambat(item);
                        const rowCls = isLate ? 'bg-rose-50/90 border-l-4 border-l-rose-600 terlambat-row' : 'hover:bg-slate-50/70';
                        let statusClass = 'bg-slate-100 text-slate-700 border-slate-200';
                        if (item.status === 'DISETUJUI') statusClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                        if (item.status === 'DITOLAK') statusClass = 'bg-rose-100 text-rose-700 border-rose-200';
                        if (item.status === 'PENDING') statusClass = 'bg-amber-100 text-amber-700 border-amber-200';
                        const statusLabel = isLate
                            ? `<span class="px-2.5 py-1 text-[11px] font-extrabold rounded-md bg-rose-600 text-white">TERLAMBAT</span>`
                            : `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md border ${statusClass}">${item.status}</span>`;
                        const bypassTag = item.isBypass
                            ? `<span class="ml-1 px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-amber-100 text-amber-800 border border-amber-300">BYPASS</span>`
                            : '';
                        return `
                            <tr class="${rowCls}">
                                <td class="py-3.5 px-5 font-semibold">${item.tanggal}</td>
                                <td class="py-3.5 px-5 font-bold text-slate-800">${item.nama}</td>
                                <td class="py-3.5 px-5 font-semibold text-slate-600">${item.kelas}</td>
                                <td class="py-3.5 px-5">${item.jamKeluar} - ${item.jamKembali}</td>
                                <td class="py-3.5 px-5 font-semibold">${item.jamKembaliAktual ? item.jamKembaliAktual + ' WIB' : '-'}</td>
                                <td class="py-3.5 px-5 text-slate-600">${item.dikonfirmasiOleh || item.guruPiket || '-'}${bypassTag}${item.catatanBypass ? '<div class="text-[10px] text-amber-700 mt-0.5">' + item.catatanBypass + '</div>' : ''}</td>
                                <td class="py-3.5 px-5 text-center">${statusLabel}</td>
                            </tr>
                        `;
                    }).join('');
            }
        }

        async function guruSetujuiIzin(id) {
            try {
                const res = await fetch(`/api/perizinan/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ status: 'DISETUJUI' })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast('error', res.status === 409 ? 'Sudah Diproses Petugas Lain' : 'Gagal Menyetujui', data.message || 'Gagal memperbarui status.');
                    await fetchPerizinanFromApi();
                    return;
                }

                showToast('success', 'Izin Disetujui!', data.message || 'Permohonan izin telah disetujui.');
                await fetchPerizinanFromApi();
            } catch (e) {
                console.error('Error setujui:', e);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            }
        }

        async function guruTolakIzin(id) {
            try {
                const res = await fetch(`/api/perizinan/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ status: 'DITOLAK' })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast('error', res.status === 409 ? 'Sudah Diproses Petugas Lain' : 'Gagal Menolak', data.message || 'Gagal memperbarui status.');
                    await fetchPerizinanFromApi();
                    return;
                }

                showToast('error', 'Izin Ditolak', data.message || 'Permohonan izin telah ditolak.');
                await fetchPerizinanFromApi();
            } catch (e) {
                console.error('Error tolak:', e);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            }
        }

        async function konfirmasiTibaPetugas(id) {
            try {
                const res = await fetch(`/api/perizinan/${id}/konfirmasi`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ is_bypass: false })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast('error', res.status === 409 ? 'Sudah Dikonfirmasi Petugas Lain' : 'Konfirmasi Gagal', data.message || 'Gagal mengonfirmasi kepulangan.');
                    await fetchPerizinanFromApi();
                    return;
                }

                showToast('success', 'Siswa Kembali', data.message || 'Kepulangan siswa telah dikonfirmasi.');
                await fetchPerizinanFromApi();
            } catch (e) {
                console.error('Error konfirmasi:', e);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            }
        }

        function openBypassModal(id) {
            const item = masterArchiveDatabase.find(r => r.id === id);
            if (!item) return;

            const { timeStr } = getJakartaNowParts();
            document.getElementById('bypass-permit-id').value = item.id;
            document.getElementById('bypass-student-name').textContent = `${item.nama} (${item.kelas})`;
            document.getElementById('bypass-student-meta').textContent = `Izin: ${item.jamKeluar} - ${item.jamKembali} WIB • Alasan: ${item.alasan}`;
            document.getElementById('bypass-jam-kembali').value = timeStr;
            document.getElementById('bypass-catatan').value = '';

            document.getElementById('modal-bypass-konfirmasi').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeBypassModal() {
            const modal = document.getElementById('modal-bypass-konfirmasi');
            if (modal) modal.classList.add('hidden');
        }

        async function submitBypassKonfirmasi(e) {
            if (e) e.preventDefault();
            const id = document.getElementById('bypass-permit-id').value;
            const jamAktual = document.getElementById('bypass-jam-kembali').value;
            const catatan = document.getElementById('bypass-catatan').value.trim();

            if (!catatan) {
                showToast('error', 'Catatan Wajib Diisi', 'Harap isi alasan bypass manual.');
                return false;
            }

            try {
                const res = await fetch(`/api/perizinan/${id}/konfirmasi`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({
                        is_bypass: true,
                        jam_kembali_aktual: jamAktual,
                        catatan_bypass: catatan
                    })
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast('error', 'Bypass Gagal', data.message || 'Gagal menyelesaikan izin.');
                    closeBypassModal();
                    await fetchPerizinanFromApi();
                    return false;
                }

                closeBypassModal();
                showToast('success', 'Bypass Manual Berhasil', data.message || 'Izin telah diselesaikan via Bypass Manual.');
                await fetchPerizinanFromApi();
            } catch (err) {
                console.error('Bypass error:', err);
                showToast('error', 'Error', 'Gagal menghubungi server.');
            }
            return false;
        }

        function openCurrentDetailSiswa() {
            const sortedData = getSortedMasterDatabase();
            const activePermit = getActivePermitForStudent();
            const target = activePermit || sortedData[0];
            if (!target) {
                showToast('info', 'Belum Ada Data', 'Anda belum memiliki pengajuan izin.');
                return;
            }
            showDetailModalById(target.id);
        }

        function showDetailModalById(id) {
            const item = masterArchiveDatabase.find(r => r.id === id);
            if (!item) return;
            const jamText = item.jamKembaliAktual
                ? `${item.jamKeluar} - ${item.jamKembali} (Kembali: ${item.jamKembaliAktual})`
                : `${item.jamKeluar} - ${item.jamKembali}`;
            showDetailModal(item.nama, item.kelas, item.alasan, jamText, isPermitTerlambat(item) ? 'TERLAMBAT' : item.status);
        }

        function showView(viewName, syncHistory = true, replaceHistory = false) {
            const landingView = document.getElementById('view-landing');
            const loginView = document.getElementById('view-login');
            const dashboardView = document.getElementById('view-dashboard');

            if (landingView) landingView.classList.toggle('hidden', viewName !== 'landing');
            if (loginView) loginView.classList.toggle('hidden', viewName !== 'login');
            if (dashboardView) dashboardView.classList.toggle('hidden', viewName !== 'dashboard');

            if (syncHistory) {
                if (viewName === 'landing') pushUrlState('/', replaceHistory);
                else if (viewName === 'login') pushUrlState('/login', replaceHistory);
            }
            lucide.createIcons();
        }

        function switchTab(tabId, event, syncHistory = true, replaceHistory = false) {
            if (event) event.preventDefault();

            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

            const activeTab = document.getElementById(`tab-${tabId}`);
            if (activeTab) activeTab.classList.remove('hidden');

            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.className = "nav-item flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all font-medium text-sm";
            });

            const activeNav = document.getElementById(`nav-${tabId}`);
            if (activeNav) {
                activeNav.className = "nav-item flex items-center space-x-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold shadow-lg shadow-blue-600/25 transition-all font-medium text-sm";
            }

            if (syncHistory && TAB_URL_MAP[tabId]) {
                pushUrlState(TAB_URL_MAP[tabId], replaceHistory);
            }

            if (tabId === 'siswa-ajukan') {
                renderSiswaFormAjukanState();
            } else if (tabId === 'siswa-dashboard') {
                renderSiswaDashboard();
            } else if (tabId.startsWith('guru-')) {
                renderGuruTables();
                renderGuruRiwayat();
                renderCalendarGrid();
                renderLaporanTable();
            } else if (tabId.startsWith('satpam-')) {
                renderSatpamTables();
            } else if (tabId.startsWith('admin-')) {
                renderAdminDashboard();
                renderAdminManagementTables();
            }

            lucide.createIcons();

            if (window.innerWidth < 768) {
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                }
                if (backdrop) backdrop.classList.add('hidden');
            }
        }

        function handleLogout() {
            const modal = document.getElementById('modal-logout-confirm');
            if (!modal) return;

            const avatarEl = document.getElementById('logout-user-avatar');
            const nameEl = document.getElementById('logout-user-name');
            const metaEl = document.getElementById('logout-user-meta');
            const noteBox = document.getElementById('logout-context-note');
            const noteText = document.getElementById('logout-context-text');

            if (currentUser) {
                const roleLabels = {
                    siswa: `Siswa • ${currentUser.kelas || '-'}`,
                    guru: 'Guru Piket',
                    satpam: 'Satpam Gerbang',
                    admin: 'Administrator'
                };
                if (avatarEl) avatarEl.textContent = getInitials(currentUser.name);
                if (nameEl) nameEl.textContent = currentUser.name;
                if (metaEl) metaEl.textContent = `${roleLabels[currentUser.role] || currentUser.role} (${currentUser.nisn_nip})`;

                if (noteBox && noteText) {
                    let msg = '';
                    if (currentUser.role === 'siswa') {
                        const active = getActivePermitForStudent();
                        if (active) {
                            msg = `Anda masih memiliki izin berstatus ${active.status} (${active.jamKeluar} - ${active.jamKembali} WIB).`;
                        }
                    } else {
                        const pendingCount = masterArchiveDatabase.filter(r => r.status === 'PENDING').length;
                        const lateCount = masterArchiveDatabase.filter(r => isPermitTerlambat(r)).length;
                        if (lateCount > 0) {
                            msg = `Perhatian: Masih terdapat ${lateCount} siswa berstatus TERLAMBAT di luar sekolah.`;
                        } else if (pendingCount > 0 && currentUser.role === 'guru') {
                            msg = `Info: Masih ada ${pendingCount} permohonan izin PENDING yang menunggu persetujuan.`;
                        }
                    }

                    if (msg) {
                        noteText.textContent = msg;
                        noteBox.classList.remove('hidden');
                    } else {
                        noteBox.classList.add('hidden');
                    }
                }
            }

            modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeLogoutModal() {
            const modal = document.getElementById('modal-logout-confirm');
            if (modal) modal.classList.add('hidden');
        }

        async function confirmLogout() {
            const btn = document.getElementById('btn-confirm-logout');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span>Keluar...</span>';
            }

            const prevName = currentUser?.name || '';

            try {
                const res = await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.csrf_token) setCsrfToken(data.csrf_token);
                }
            } catch (err) {
                console.error('Logout error:', err);
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i data-lucide="power" class="w-3.5 h-3.5"></i><span>Ya, Keluar</span>';
                }
            }

            closeLogoutModal();
            currentUser = null;
            loggedUserRole = null;
            masterArchiveDatabase = [];
            adminUsersList = [];
            adminKelasList = [];
            notifiedGateAlertKeys = new Set();
            hasInitializedGateAlerts = false;
            updateLandingCtaState();
            const inputUser = document.getElementById('input-username');
            const inputPass = document.getElementById('input-password');
            if (inputUser) inputUser.value = '';
            if (inputPass) inputPass.value = '';
            showView('login', true);
            lucide.createIcons();
            showToast('info', 'Sampai Jumpa!', prevName ? `Sesi ${prevName} telah ditutup dengan aman.` : 'Anda telah keluar dari sistem.');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeProfileDropdown();
                closeLogoutModal();
                closeBypassModal();
                closeDetailModal();
                closeCalendarDayModal();
                closeTambahUserModal();
                closeTambahKelasModal();
                closeLaporGerbangModal();
            }
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (sidebar) {
                const willOpen = sidebar.classList.contains('-translate-x-full');
                sidebar.classList.toggle('-translate-x-full');
                if (backdrop) backdrop.classList.toggle('hidden', !willOpen);
            }
        }

        function showDetailModal(nama, kelas, alasan, jam, status) {
            const elNama = document.getElementById('detail-nama');
            const elKelas = document.getElementById('detail-kelas');
            const elAlasan = document.getElementById('detail-alasan');
            const elJam = document.getElementById('detail-jam');
            const statusPill = document.getElementById('detail-status-pill');

            if (elNama) elNama.textContent = nama;
            if (elKelas) elKelas.textContent = kelas;
            if (elAlasan) elAlasan.textContent = alasan;
            if (elJam) elJam.textContent = jam;

            if (statusPill) {
                statusPill.textContent = status;
                if (status === 'TERLAMBAT') {
                    statusPill.className = 'inline-block mt-1 px-2.5 py-1 text-[11px] font-extrabold rounded-md bg-rose-600 text-white';
                } else if (status === 'DISETUJUI') {
                    statusPill.className = 'inline-block mt-1 px-2.5 py-1 text-[11px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200';
                } else if (status === 'DITOLAK') {
                    statusPill.className = 'inline-block mt-1 px-2.5 py-1 text-[11px] font-bold rounded-md bg-rose-100 text-rose-700 border border-rose-200';
                } else if (status === 'SELESAI') {
                    statusPill.className = 'inline-block mt-1 px-2.5 py-1 text-[11px] font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200';
                } else {
                    statusPill.className = 'inline-block mt-1 px-2.5 py-1 text-[11px] font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200';
                }
            }

            const modal = document.getElementById('modal-detail');
            if (modal) modal.classList.remove('hidden');
        }

        function closeDetailModal() {
            const modal = document.getElementById('modal-detail');
            if (modal) modal.classList.add('hidden');
        }
    </script>
</body>
</html>
