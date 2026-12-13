<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183d32">
    <title>Rem Jajan — Jaga jatahmu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/rem-jajan.css') }}">
    <script src="{{ asset('js/rem-jajan.js') }}" defer></script>
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="Rem Jajan, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 5.5 31.7 10v9.2c0 7.4-4.9 12.9-11.7 15.3C13.2 32.1 8.3 26.6 8.3 19.2V10L20 5.5Z" fill="currentColor" opacity=".18"/>
                        <path d="m13.5 20.4 4.5 4.3 9-10" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="brand-name">rem<span>jajan</span></span>
            </a>
            <div class="user-menu">
                <span class="topbar-note"><span class="status-dot"></span> Hai, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <main>
            <section class="welcome">
                <div>
                    <p class="eyebrow">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                    <h1>Jajan boleh.<br><span>Boncos jangan.</span></h1>
                    <p class="welcome-copy">Catat pengeluaranmu, biar kamu tahu ke mana perginya.</p>
                </div>
                <div class="welcome-art" aria-hidden="true">
                    <span class="art-sun"></span>
                    <span class="art-leaf leaf-one"></span>
                    <span class="art-leaf leaf-two"></span>
                    <span class="art-leaf leaf-three"></span>
                    <span class="art-pot"></span>
                </div>
            </section>

            @if (session('status'))
                <div class="app-message is-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="app-message" role="alert">{{ $errors->first() }}</div>
            @endif

            <nav class="tabs" aria-label="Menu utama">
                <button class="tab-button is-active" type="button" data-tab="record" aria-selected="true">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                    Catat
                </button>
                <button class="tab-button" type="button" data-tab="income" aria-selected="false">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 16V4m0 0L6 8m4-4 4 4M4 16h12"/></svg>
                    Pemasukan
                </button>
                <button class="tab-button" type="button" data-tab="report" aria-selected="false">
                    <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 16V9m6 7V4m6 12v-5"/></svg>
                    Laporan
                </button>
            </nav>

            <section class="tab-panel" id="record-panel" aria-labelledby="record-heading">
                <div class="dashboard-grid">
                    @php
                        $remaining = $dailyLimit - $todayTotal;
                        $usagePercent = ($todayTotal / $dailyLimit) * 100;
                        $progressWidth = min(100, $usagePercent);
                    @endphp
                    <article id="budget-card" class="budget-card {{ $usagePercent > 100 ? 'is-over' : ($usagePercent >= 80 ? 'is-warning' : '') }}">
                        <div class="budget-top">
                            <div>
                                <p class="card-label">SISA JATAH HARI INI</p>
                                <p class="budget-amount">{{ 'Rp' . number_format(max(0, $remaining), 0, ',', '.') }}</p>
                            </div>
                            <span class="budget-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M4 8.5A2.5 2.5 0 0 1 6.5 6H20v13H6.5A2.5 2.5 0 0 1 4 16.5v-8Z"/><path d="M4 9h16m-5 5h2"/></svg>
                            </span>
                        </div>
                        <div class="budget-track" aria-label="Penggunaan batas harian">
                            <span style="width: {{ $progressWidth }}%"></span>
                        </div>
                        <div class="budget-foot">
                            <span>Terpakai {{ 'Rp' . number_format($todayTotal, 0, ',', '.') }}</span>
                            <span>Batas {{ 'Rp' . number_format($dailyLimit, 0, ',', '.') }}</span>
                        </div>
                        <p class="budget-caption" id="budget-caption">
                            @if ($usagePercent > 100)
                                Lewat {{ 'Rp' . number_format($todayTotal - $dailyLimit, 0, ',', '.') }} dari batas harian
                            @elseif ($usagePercent >= 80)
                                Hampir habis, pilih jajan dengan bijak ya
                            @else
                                Masih aman, jatahmu terjaga ✨
                            @endif
                        </p>
                    </article>

                    <article class="limit-card">
                        <div class="limit-heading">
                            <span class="limit-icon" aria-hidden="true">◎</span>
                            <div><h2>Batas harian</h2><p>Biar jajan tetap terkendali</p></div>
                        </div>
                        <form id="limit-form" class="limit-form" method="POST" action="{{ route('settings.daily-limit.update') }}">
                            @csrf
                            @method('PUT')
                            <label class="sr-only" for="daily-limit">Batas pengeluaran harian</label>
                            <span class="input-prefix">Rp</span>
                            <input id="daily-limit" name="daily_limit" type="number" min="1" step="1" inputmode="numeric" value="{{ $dailyLimit }}" required>
                            <button class="button button-dark limit-submit" type="submit">Atur</button>
                        </form>
                    </article>
                </div>

                @php $monthBudgetProgressWidth = min(100, $monthBudgetUsagePercent); @endphp
                <article class="monthly-budget-card {{ $monthBudgetUsagePercent > 100 ? 'is-over' : ($monthlyLimit !== null && $monthBudgetUsagePercent >= 80 ? 'is-warning' : '') }}">
                    <div class="monthly-budget-details">
                        <div class="limit-heading">
                            <span class="limit-icon" aria-hidden="true">◷</span>
                            <div><h2>Anggaran bulanan · {{ $monthLabel }}</h2><p>Batas dan pengeluaran dihitung per bulan kalender</p></div>
                        </div>
                        @if ($monthlyLimit !== null)
                            <div class="monthly-budget-numbers">
                                <div><span>Anggaran</span><strong>{{ 'Rp' . number_format($monthlyLimit, 0, ',', '.') }}</strong></div>
                                <div><span>Terpakai</span><strong>{{ 'Rp' . number_format($monthTotal, 0, ',', '.') }}</strong></div>
                                <div>
                                    <span>{{ $monthBudgetRemaining < 0 ? 'Melebihi anggaran' : 'Sisa anggaran' }}</span>
                                    <strong class="{{ $monthBudgetRemaining < 0 ? 'is-negative' : '' }}">{{ $monthBudgetRemaining < 0 ? '-Rp' . number_format(abs($monthBudgetRemaining), 0, ',', '.') : 'Rp' . number_format($monthBudgetRemaining, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                            <div class="monthly-progress-track" aria-label="Penggunaan anggaran bulanan">
                                <span style="width: {{ $monthBudgetProgressWidth }}%"></span>
                            </div>
                        @else
                            <p class="monthly-budget-unset">Atur anggaran bulanan untuk memantau sisa pengeluaranmu. Kamu tetap bisa mencatat pengeluaran sebelum mengaturnya.</p>
                        @endif
                        <p class="monthly-net {{ $monthNet < 0 ? 'is-negative' : '' }}">Saldo bersih bulan ini: <strong>{{ $monthNet < 0 ? '-Rp' . number_format(abs($monthNet), 0, ',', '.') : 'Rp' . number_format($monthNet, 0, ',', '.') }}</strong> <span>(pemasukan dikurangi pengeluaran)</span></p>
                    </div>
                    <form class="monthly-limit-form" method="POST" action="{{ route('settings.monthly-limit.update') }}">
                        @csrf
                        @method('PUT')
                        <label for="monthly-limit">Batas pengeluaran per bulan</label>
                        <div class="limit-form">
                            <span class="input-prefix">Rp</span>
                            <input id="monthly-limit" name="monthly_limit" type="number" min="1" max="2147483647" step="1" inputmode="numeric" placeholder="Contoh: 2000000" value="{{ old('monthly_limit', $monthlyLimit) }}" required>
                        </div>
                        <button class="button button-dark monthly-limit-submit" type="submit">Simpan anggaran</button>
                    </form>
                </article>

                <div class="section-heading">
                    <div><p class="eyebrow">TRANSAKSI BARU</p><h2 id="record-heading">Catat jajanmu</h2></div>
                    <span class="heading-sparkle" aria-hidden="true">✳</span>
                </div>

                <form id="expense-form" class="expense-form" method="POST" action="{{ route('expenses.store') }}">
                    @csrf
                    <input type="hidden" name="confirmed" id="confirmed" value="0">
                    <div class="form-field amount-field">
                        <label for="amount">Nominal</label>
                        <div class="amount-input-wrap">
                            <span class="input-prefix">Rp</span>
                            <input id="amount" name="amount" type="number" min="1" step="1" inputmode="numeric" placeholder="0" value="{{ old('amount') }}" required>
                        </div>
                        <div class="quick-amounts" aria-label="Pilihan nominal cepat">
                            <button type="button" data-amount="5000">5rb</button>
                            <button type="button" data-amount="10000">10rb</button>
                            <button type="button" data-amount="20000">20rb</button>
                            <button type="button" data-amount="50000">50rb</button>
                        </div>
                    </div>
                    <div class="form-field">
                        <label id="category-label">Kategori</label>
                        @php
                            $categoryIcons = ['Sarapan' => '🥐', 'Makan' => '🍜', 'Kopi' => '☕', 'Jajan' => '🍡', 'Belanja' => '🛍️', 'Transport' => '🚌', 'Lainnya' => '✦'];
                            $defaultCategoryId = $categories->firstWhere('name', 'Jajan')?->id ?? $categories->first()?->id;
                        @endphp
                        <div class="category-options" role="radiogroup" aria-labelledby="category-label">
                            @foreach ($categories as $category)
                                <label class="category-option">
                                    <input
                                        type="radio"
                                        name="category_id"
                                        value="{{ $category->id }}"
                                        @checked((string) old('category_id', $defaultCategoryId) === (string) $category->id)
                                        @required($loop->first)
                                    >
                                    <span class="category-choice">
                                        <span aria-hidden="true">{{ $categoryIcons[$category->name] ?? '✦' }}</span>
                                        {{ $category->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="note">Keterangan <span class="optional">(opsional)</span></label>
                        <input id="note" name="note" type="text" maxlength="80" placeholder="Contoh: Es kopi susu" value="{{ old('note') }}">
                    </div>
                    <div class="form-field date-field">
                        <label for="spent-on">Tanggal</label>
                        <input id="spent-on" name="spent_on" type="date" value="{{ old('spent_on', $selectedDate) }}" required>
                    </div>
                    <button class="button button-gold save-button" type="submit">
                        <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                        Simpan pengeluaran
                    </button>
                </form>

                <section class="transactions-section" aria-labelledby="transactions-heading">
                    <div class="transactions-heading">
                        <div>
                            <h2 id="transactions-heading">Pengeluaran {{ \Illuminate\Support\Carbon::parse($selectedDate)->locale('id')->isToday() ? 'hari ini' : \Illuminate\Support\Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }}</h2>
                            <p>{{ \Illuminate\Support\Carbon::parse($selectedDate)->locale('id')->translatedFormat('l, d F Y') }}</p>
                        </div>
                        <span class="transaction-count">{{ $selectedExpenses->count() }} transaksi</span>
                    </div>
                    <form id="date-filter" method="GET" action="{{ route('dashboard') }}" class="date-filter">
                        <label for="filter-date">Lihat tanggal:</label>
                        <input id="filter-date" name="date" type="date" value="{{ $selectedDate }}">
                    </form>
                    <ul class="transaction-list">
                        @forelse ($selectedExpenses as $expense)
                            @php
                                $icons = ['Sarapan' => '🥐', 'Makan' => '🍜', 'Kopi' => '☕', 'Jajan' => '🍡', 'Belanja' => '🛍️', 'Transport' => '🚌', 'Lainnya' => '✦'];
                            @endphp
                            <li class="transaction-item">
                                <span class="category-icon" aria-hidden="true">{{ $icons[$expense->category->name] ?? '✦' }}</span>
                                <div class="transaction-main">
                                    <strong>{{ $expense->category->name }}</strong>
                                    <span>{{ $expense->note ?: 'Tanpa keterangan' }}</span>
                                </div>
                                <span class="transaction-amount">{{ 'Rp' . number_format($expense->amount, 0, ',', '.') }}</span>
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-button" type="submit" aria-label="Hapus {{ $expense->category->name }}">×</button>
                                </form>
                            </li>
                        @empty
                            <li class="empty-state">Belum ada catatan untuk tanggal ini. Catatan pertamamu dimulai di sini 🌱</li>
                        @endforelse
                    </ul>
                </section>
            </section>

            <section class="tab-panel income-panel" id="income-panel" aria-labelledby="income-heading" hidden>
                <div class="section-heading income-title">
                    <div>
                        <p class="eyebrow">CATAT YANG KAMU TERIMA</p>
                        <h2 id="income-heading">Pemasukan</h2>
                    </div>
                    <span class="heading-sparkle" aria-hidden="true">✳</span>
                </div>
                <p class="income-intro">Pemasukan pasti seperti gaji dicatat manual setiap kali diterima. Pemasukan sampingan juga bisa dicatat terpisah.</p>

                <div class="report-summary income-summary">
                    <article class="summary-card">
                        <span class="summary-icon">↗</span>
                        <p>Total pemasukan {{ $monthLabel }}</p>
                        <strong>{{ 'Rp' . number_format($monthIncomeTotal, 0, ',', '.') }}</strong>
                        <span>{{ $monthIncomeCount }} pemasukan</span>
                    </article>
                    <article class="summary-card summary-card-soft income-mix-card">
                        <span class="summary-icon">✳</span>
                        <p>Rincian bulan ini</p>
                        <div class="income-mix-row"><span>Pasti</span><strong>{{ 'Rp' . number_format($monthFixedIncomeTotal, 0, ',', '.') }}</strong></div>
                        <div class="income-mix-row"><span>Sampingan</span><strong>{{ 'Rp' . number_format($monthExtraIncomeTotal, 0, ',', '.') }}</strong></div>
                    </article>
                </div>

                <div class="section-heading income-form-heading">
                    <div><p class="eyebrow">PENERIMAAN BARU</p><h2>Tambah pemasukan</h2></div>
                    <span class="heading-sparkle" aria-hidden="true">✳</span>
                </div>
                <form id="income-form" class="expense-form" method="POST" action="{{ route('incomes.store') }}">
                    @csrf
                    <div class="form-field income-type-field">
                        <label id="income-type-label">Jenis pemasukan</label>
                        <div class="category-options" role="radiogroup" aria-labelledby="income-type-label">
                            <label class="category-option">
                                <input type="radio" name="income_type" value="fixed" @checked(old('income_type', 'fixed') === 'fixed') required>
                                <span class="category-choice"><span aria-hidden="true">💼</span> Pasti</span>
                            </label>
                            <label class="category-option">
                                <input type="radio" name="income_type" value="extra" @checked(old('income_type') === 'extra')>
                                <span class="category-choice"><span aria-hidden="true">✨</span> Sampingan</span>
                            </label>
                        </div>
                    </div>
                    <div class="form-field amount-field">
                        <label for="income-amount">Nominal</label>
                        <div class="amount-input-wrap">
                            <span class="input-prefix">Rp</span>
                            <input id="income-amount" name="amount" type="number" min="1" step="1" inputmode="numeric" placeholder="0" value="{{ old('amount') }}" required>
                        </div>
                    </div>
                    <div class="form-field">
                        <label for="income-source">Sumber pemasukan</label>
                        <input id="income-source" name="source" type="text" maxlength="80" placeholder="Contoh: Gaji, freelance" value="{{ old('source') }}" required>
                    </div>
                    <div class="form-field">
                        <label for="received-on">Tanggal diterima</label>
                        <input id="received-on" name="received_on" type="date" value="{{ old('received_on', now()->toDateString()) }}" required>
                    </div>
                    <div class="form-field">
                        <label for="income-note">Keterangan <span class="optional">(opsional)</span></label>
                        <input id="income-note" name="note" type="text" maxlength="80" placeholder="Catatan tambahan" value="{{ old('note') }}">
                    </div>
                    <button class="button button-gold save-button" type="submit">
                        <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4v12m-5-5 5 5 5-5"/></svg>
                        Simpan pemasukan
                    </button>
                </form>

                <section class="transactions-section" aria-labelledby="income-list-heading">
                    <div class="transactions-heading">
                        <div>
                            <h2 id="income-list-heading">Riwayat pemasukan</h2>
                            <p>{{ $incomeEntries->count() }} catatan, terbaru lebih dulu</p>
                        </div>
                    </div>
                    <ul class="transaction-list">
                        @forelse ($incomeEntries as $income)
                            <li class="transaction-item">
                                <span class="income-icon" aria-hidden="true">{{ $income->income_type === 'fixed' ? '💼' : '✨' }}</span>
                                <div class="transaction-main">
                                    <strong>{{ $income->source }}</strong>
                                    <span>{{ $income->income_type === 'fixed' ? 'Pemasukan pasti' : 'Pemasukan sampingan' }} · {{ $income->received_on->locale('id')->translatedFormat('d M Y') }}{{ $income->note ? ' · '.$income->note : '' }}</span>
                                </div>
                                <span class="transaction-amount income-amount">+{{ 'Rp' . number_format($income->amount, 0, ',', '.') }}</span>
                                <form method="POST" action="{{ route('incomes.destroy', $income) }}" onsubmit="return confirm('Hapus catatan pemasukan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-button" type="submit" aria-label="Hapus pemasukan {{ $income->source }}">×</button>
                                </form>
                            </li>
                        @empty
                            <li class="empty-state">Belum ada pemasukan yang dicatat. Catat saat uangnya sudah diterima 🌱</li>
                        @endforelse
                    </ul>
                </section>
            </section>

            <section class="tab-panel report-panel" id="report-panel" aria-labelledby="report-heading" hidden>
                <div class="section-heading report-title">
                    <div><p class="eyebrow">LIHAT KEBIASAANMU</p><h2 id="report-heading">Ringkasan pengeluaran</h2></div>
                    <div class="report-actions">
                        <a class="button button-dark export-button" href="{{ route('expenses.export') }}">
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3v9m0 0 3.5-3.5M10 12 6.5 8.5M4 13v3h12v-3"/></svg>
                            Unduh CSV
                        </a>
                        <span class="heading-sparkle" aria-hidden="true">✳</span>
                    </div>
                </div>
                <div class="report-summary">
                    <article class="summary-card">
                        <span class="summary-icon">◷</span>
                        <p>Pengeluaran {{ $monthLabel }}</p>
                        <strong id="monthly-total">{{ 'Rp' . number_format($monthTotal, 0, ',', '.') }}</strong>
                        <span>{{ $monthCount }} transaksi</span>
                    </article>
                    <article class="summary-card summary-card-soft">
                        <span class="summary-icon">↗</span>
                        <p>Pemasukan {{ $monthLabel }}</p>
                        <strong>{{ 'Rp' . number_format($monthIncomeTotal, 0, ',', '.') }}</strong>
                        <span>manual dicatat saat diterima</span>
                    </article>
                    <article class="summary-card">
                        <span class="summary-icon">↔</span>
                        <p>Selisih bulan ini</p>
                        <strong class="{{ $monthNet < 0 ? 'is-negative' : '' }}">{{ $monthNet < 0 ? '-Rp' . number_format(abs($monthNet), 0, ',', '.') : 'Rp' . number_format($monthNet, 0, ',', '.') }}</strong>
                        <span>pemasukan dikurangi pengeluaran</span>
                    </article>
                    <article class="summary-card summary-card-soft">
                        <span class="summary-icon">✳</span>
                        <p>Rata-rata per hari</p>
                        <strong>{{ 'Rp' . number_format($monthAverage, 0, ',', '.') }}</strong>
                        <span>berdasarkan hari tercatat</span>
                    </article>
                </div>
                <article class="report-card chart-card">
                    <div class="report-card-heading">
                        <div><h3>7 hari terakhir</h3><p>Pengeluaran harianmu</p></div>
                        <span class="chart-legend"><i></i> Dalam batas <i class="over"></i> Lewat batas</span>
                    </div>
                    @php $weeklyMaximum = max([$dailyLimit, ...$weeklyReport->pluck('total')->all(), 1]); @endphp
                    <div class="chart" role="img" aria-label="Grafik pengeluaran tujuh hari terakhir">
                        @foreach ($weeklyReport as $day)
                            <div class="chart-day" aria-label="{{ $day['date']->locale('id')->translatedFormat('l, d F') }}: {{ 'Rp' . number_format($day['total'], 0, ',', '.') }}">
                                <span class="chart-value">{{ $day['total'] ? 'Rp' . number_format($day['total'], 0, ',', '.') : '' }}</span>
                                <div class="chart-bar-track">
                                    <span class="chart-bar {{ $day['total'] > $dailyLimit ? 'is-over' : '' }}" style="height: {{ $day['total'] ? max(4, ($day['total'] / $weeklyMaximum) * 100) : 0 }}%"></span>
                                </div>
                                <span class="chart-label">{{ $day['date']->locale('id')->translatedFormat('D') }}</span>
                            </div>
                        @endforeach
                    </div>
                </article>
                <div class="report-columns">
                    <article class="report-card category-card">
                        <div class="report-card-heading"><div><h3>Ke mana jajanmu?</h3><p>Porsi per kategori bulan ini</p></div></div>
                        <div class="category-breakdown">
                            @forelse ($categoryReport as $index => $category)
                                @php
                                    $icons = ['Sarapan' => '🥐', 'Makan' => '🍜', 'Kopi' => '☕', 'Jajan' => '🍡', 'Belanja' => '🛍️', 'Transport' => '🚌', 'Lainnya' => '✦'];
                                    $colors = ['#6e9b7c', '#d4a742', '#8ba6a0', '#d98a6e', '#8291b1', '#bd8b55', '#9b8cb1'];
                                    $share = $monthTotal ? ($category['total'] / $monthTotal) * 100 : 0;
                                @endphp
                                <div class="category-row">
                                    <span class="category-row-icon">{{ $icons[$category['name']] ?? '✦' }}</span>
                                    <div class="category-row-info">
                                        <div><span>{{ $category['name'] }}</span><span>{{ round($share) }}%</span></div>
                                        <div class="category-track"><span style="width: {{ $share }}%; background-color: {{ $colors[$index % count($colors)] }}"></span></div>
                                    </div>
                                    <span class="category-row-total">{{ 'Rp' . number_format($category['total'], 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <p class="report-empty">Belum ada pengeluaran bulan ini.</p>
                            @endforelse
                        </div>
                    </article>
                    <article class="report-card daily-card">
                        <div class="report-card-heading"><div><h3>Rekap harian</h3><p>Pengeluaran per tanggal</p></div></div>
                        <div class="daily-breakdown">
                            @forelse ($dailyReport as $day)
                                <div class="daily-row">
                                    <span class="daily-row-date">{{ $day['date']->locale('id')->translatedFormat('l, d F') }}</span>
                                    <span class="daily-row-total">{{ 'Rp' . number_format($day['total'], 0, ',', '.') }}<small>{{ $day['count'] }} transaksi</small></span>
                                </div>
                            @empty
                                <p class="report-empty">Rekap akan muncul setelah kamu mencatat.</p>
                            @endforelse
                        </div>
                    </article>
                </div>
            </section>

            <footer class="footer">
                <span>Rem Jajan</span>
                <span>Dibuat untuk dompet yang lebih tenang <span class="footer-heart">♥</span></span>
            </footer>
        </main>
    </div>

    <dialog class="confirm-dialog" id="limit-dialog" aria-labelledby="dialog-heading">
        <div class="dialog-icon" aria-hidden="true">!</div>
        <p class="eyebrow">REM DULU SEBENTAR</p>
        <h2 id="dialog-heading">Batas pengeluaran terlewati</h2>
        @if (session('limit_warning.daily'))
            <p class="dialog-message">
                Total pengeluaran tanggal {{ session('limit_warning.daily.date') }} menjadi Rp{{ number_format(session('limit_warning.daily.new_total'), 0, ',', '.') }},
                melewati batas harian Rp{{ number_format(session('limit_warning.daily.limit'), 0, ',', '.') }}.
            </p>
        @endif
        @if (session('limit_warning.monthly'))
            <p class="dialog-message">
                Total pengeluaran {{ session('limit_warning.monthly.month') }} menjadi Rp{{ number_format(session('limit_warning.monthly.new_total'), 0, ',', '.') }},
                melewati anggaran bulanan Rp{{ number_format(session('limit_warning.monthly.limit'), 0, ',', '.') }}.
            </p>
        @endif
        @if (session('limit_warning'))
            <p class="dialog-message">Kamu tetap bisa menyimpan catatan ini jika ingin melanjutkan.</p>
        @endif
        <div class="dialog-actions">
            <button class="button button-outline" id="cancel-expense" type="button">Batal</button>
            <button class="button button-dark" id="confirm-expense" type="button">Tetap simpan</button>
        </div>
    </dialog>
</body>
</html>
