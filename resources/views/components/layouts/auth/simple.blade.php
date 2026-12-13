<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#183d32">
        <title>Akun — Rem Jajan</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/rem-jajan-auth.css') }}">
    </head>
    <body class="auth-page">
        <div class="auth-shell">
            <header class="auth-topbar">
                <a class="auth-brand" href="{{ route('home') }}" wire:navigate aria-label="Rem Jajan, halaman utama">
                    <span class="auth-brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 40 40" fill="none">
                            <path d="M20 5.5 31.7 10v9.2c0 7.4-4.9 12.9-11.7 15.3C13.2 32.1 8.3 26.6 8.3 19.2V10L20 5.5Z" fill="currentColor" opacity=".18"/>
                            <path d="m13.5 20.4 4.5 4.3 9-10" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="auth-brand-name">rem<span>jajan</span></span>
                </a>
                <a class="auth-home-link" href="{{ route('home') }}" wire:navigate>
                    <span aria-hidden="true">←</span> Kembali ke beranda
                </a>
            </header>

            <main class="auth-main">
                <aside class="auth-aside">
                    <div class="auth-aside-content">
                        <p class="auth-aside-kicker"><span></span> TEMAN KECIL BUAT DOMPETMU</p>
                        <h1>Jajan boleh.<br><span>Boncos jangan.</span></h1>
                        <p class="auth-aside-copy">Mulai catat pengeluaran kecilmu hari ini. Biar lebih sadar, lebih tenang, dan tetap bisa jajan.</p>
                        <div class="auth-aside-art" aria-hidden="true">
                            <span class="auth-art-sun"></span>
                            <span class="auth-art-leaf auth-art-leaf-one"></span>
                            <span class="auth-art-leaf auth-art-leaf-two"></span>
                            <span class="auth-art-leaf auth-art-leaf-three"></span>
                            <span class="auth-art-pot"></span>
                        </div>
                    </div>
                    <p class="auth-aside-foot">Satu akun, satu catatan yang privat <span>✳</span></p>
                </aside>

                <section class="auth-card" aria-label="Formulir akun">
                    <div class="auth-card-inner">
                        {{ $slot }}
                    </div>
                    <p class="auth-card-note"><span aria-hidden="true">🔒</span> Catatanmu hanya bisa dilihat oleh akunmu.</p>
                </section>
            </main>

            <footer class="auth-footer">
                <span>Rem Jajan</span>
                <span>Dibuat untuk dompet yang lebih tenang <b>♥</b></span>
            </footer>
        </div>
        @fluxScripts
    </body>
</html>
