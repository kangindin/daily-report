<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183d32">
    <meta name="description" content="Catat pengeluaran harian dengan mudah dan jaga jatah jajanmu.">
    <title>Rem Jajan — Jaga jatahmu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rem-jajan.css') }}">
</head>
<body>
    <div class="page-shell landing-shell">
        <header class="topbar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 5.5 31.7 10v9.2c0 7.4-4.9 12.9-11.7 15.3C13.2 32.1 8.3 26.6 8.3 19.2V10L20 5.5Z" fill="currentColor" opacity=".18"/>
                        <path d="m13.5 20.4 4.5 4.3 9-10" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="brand-name">rem<span>jajan</span></span>
            </a>
            <div class="landing-actions">
                <a class="landing-login" href="{{ route('login') }}">Masuk</a>
                <a class="button button-dark landing-signup" href="{{ route('register') }}">Buat akun</a>
            </div>
        </header>
        <main class="landing-main">
            <section class="welcome landing-hero">
                <div>
                    <p class="eyebrow"><span class="status-dot"></span> TEMAN KECIL BUAT DOMPETMU</p>
                    <h1>Jajan boleh.<br><span>Boncos jangan.</span></h1>
                    <p class="welcome-copy">Pengeluaran kecil kalau dikumpulkan bisa jadi banyak. Catat dengan mudah, atur batas harian, dan lihat kebiasaan jajanmu.</p>
                    <div class="landing-cta">
                        <a class="button button-gold" href="{{ route('register') }}">Mulai catat gratis <span aria-hidden="true">→</span></a>
                        <a class="landing-secondary" href="{{ route('login') }}">Sudah punya akun? Masuk</a>
                    </div>
                    <p class="landing-privacy"><span aria-hidden="true">🔒</span> Catatanmu privat dan hanya bisa dilihat oleh akunmu.</p>
                </div>
                <div class="welcome-art" aria-hidden="true">
                    <span class="art-sun"></span>
                    <span class="art-leaf leaf-one"></span>
                    <span class="art-leaf leaf-two"></span>
                    <span class="art-leaf leaf-three"></span>
                    <span class="art-pot"></span>
                </div>
            </section>
            <section class="landing-features" aria-label="Fitur Rem Jajan">
                <article><span>✎</span><h2>Catat cepat</h2><p>Masukkan nominal, pilih kategori, selesai.</p></article>
                <article><span>◉</span><h2>Jaga batas</h2><p>Dapat peringatan sebelum pengeluaran harian kelewat.</p></article>
                <article><span>▥</span><h2>Lihat polanya</h2><p>Rekap pengeluaran harian, bulanan, dan per kategori.</p></article>
            </section>
        </main>
        <footer class="footer"><span>Rem Jajan</span><span>Dibuat untuk dompet yang lebih tenang <span class="footer-heart">♥</span></span></footer>
    </div>
</body>
</html>
