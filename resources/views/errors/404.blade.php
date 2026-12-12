<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | IZINKU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (savedTheme === 'system' && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-slate-100 dark:bg-[#0b0f19] text-slate-800 dark:text-slate-100 flex items-center justify-center p-4 font-sans">
    <div class="max-w-md w-full bg-white dark:bg-[#151d2e] border border-slate-200 dark:border-slate-800 rounded-3xl shadow-xl p-8 text-center space-y-5">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 font-extrabold text-2xl mx-auto">
            404
        </div>
        <div class="space-y-2">
            <h1 class="text-xl font-extrabold tracking-tight">Halaman Tidak Ditemukan</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                URL <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-rose-600 dark:text-rose-400">{{ request()->getPathInfo() }}</code> tidak terdaftar atau tidak valid dalam sistem IZINKU.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-2.5 pt-2">
            <a href="/" class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-md shadow-blue-600/20 transition-all">
                Kembali ke Beranda
            </a>
            <a href="/login" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold transition-all">
                Ke Halaman Login
            </a>
        </div>
    </div>
</body>
</html>
