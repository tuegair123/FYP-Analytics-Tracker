<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis FYP</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --surface2: #18181f;
            --border: rgba(255,255,255,0.07);
            --accent: #fb7185;
            --accent2: #c084fc;
            --accent3: #38bdf8;
            --success: #34d399;
            --warning: #fbbf24;
            --text: #f1f0f5;
            --text-muted: #6b6a7a;
            --text-dim: #9998a8;
            --radius: 20px;
            --radius-sm: 12px;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            min-height: 100vh;
            padding: 40px 16px 80px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 500px;
            background: radial-gradient(ellipse, rgba(192,132,252,0.12) 0%, rgba(251,113,133,0.06) 40%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 36px;
            animation: fadeDown 0.55s ease both;
        }

        .page-header-left .tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(251,113,133,0.1);
            border: 1px solid rgba(251,113,133,0.25);
            color: var(--accent);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 100px;
            margin-bottom: 14px;
        }

        .page-header-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(22px, 4vw, 32px);
            font-weight: 800;
            background: linear-gradient(135deg, #f1f0f5 30%, var(--accent2) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.15;
            margin-bottom: 8px;
        }

        .page-header-left p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-dim);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            padding: 10px 18px;
            text-decoration: none;
            white-space: nowrap;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
            flex-shrink: 0;
            margin-top: 4px;
        }

        .btn-back:hover {
            border-color: rgba(251,113,133,0.4);
            color: var(--accent);
            background: rgba(251,113,133,0.05);
        }

        /* ── Summary Cards ── */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeUp 0.55s ease 0.1s both;
        }

        @media (max-width: 580px) { .summary-grid { grid-template-columns: 1fr; } }

        .summary-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 22px 20px;
            position: relative;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.2s;
        }

        .summary-card:hover { transform: translateY(-2px); }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }

        .summary-card.blue::before  { background: linear-gradient(90deg, var(--accent3), transparent); }
        .summary-card.green::before { background: linear-gradient(90deg, var(--success), transparent); }
        .summary-card.yellow::before { background: linear-gradient(90deg, var(--warning), transparent); }

        .summary-card:hover { border-color: rgba(255,255,255,0.13); }

        .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            margin-bottom: 14px;
        }

        .icon-blue   { background: rgba(56,189,248,0.12); }
        .icon-green  { background: rgba(52,211,153,0.12); }
        .icon-yellow { background: rgba(251,191,36,0.12); }

        .summary-card .label {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .summary-card .value {
            font-family: 'Syne', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }

        .summary-card .value span {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 400;
            color: var(--text-muted);
            margin-left: 4px;
        }

        /* ── Insight Cards ── */
        .insight-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
            animation: fadeUp 0.55s ease 0.2s both;
        }

        @media (max-width: 580px) { .insight-grid { grid-template-columns: 1fr; } }

        .insight-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            transition: border-color 0.2s, transform 0.2s;
        }

        .insight-card:hover { transform: translateY(-2px); border-color: rgba(255,255,255,0.12); }

        .insight-num {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .insight-num::before {
            content: '';
            display: inline-block;
            width: 20px;
            height: 2px;
            border-radius: 2px;
        }

        .insight-card.c1 .insight-num { color: var(--accent3); }
        .insight-card.c1 .insight-num::before { background: var(--accent3); }
        .insight-card.c2 .insight-num { color: var(--accent); }
        .insight-card.c2 .insight-num::before { background: var(--accent); }
        .insight-card.c3 .insight-num { color: var(--success); }
        .insight-card.c3 .insight-num::before { background: var(--success); }

        .insight-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .insight-card p {
            font-size: 13px;
            line-height: 1.65;
            color: var(--text-muted);
        }

        /* ── Formula Card ── */
        .formula-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.55s ease 0.3s both;
        }

        .formula-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 0%, rgba(192,132,252,0.08) 0%, transparent 65%);
            pointer-events: none;
        }

        .formula-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(192,132,252,0.12);
            border: 1px solid rgba(192,132,252,0.25);
            color: var(--accent2);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 100px;
            margin-bottom: 20px;
        }

        .formula-card h2 {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 16px;
        }

        .formula-text {
            font-size: 15px;
            line-height: 1.75;
            color: var(--text-dim);
            max-width: 640px;
            margin: 0 auto;
        }

        .formula-text strong {
            color: var(--text);
            font-weight: 600;
        }

        /* ── Pill tags inside formula ── */
        .pill {
            display: inline-block;
            border-radius: 6px;
            padding: 1px 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .pill-pink   { background: rgba(251,113,133,0.15); color: var(--accent); }
        .pill-purple { background: rgba(192,132,252,0.15); color: var(--accent2); }
        .pill-blue   { background: rgba(56,189,248,0.15);  color: var(--accent3); }

        /* ── Empty State ── */
        .empty-state {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 60px 32px;
            text-align: center;
            animation: fadeUp 0.55s ease 0.2s both;
        }

        .empty-state .emoji { font-size: 40px; margin-bottom: 18px; }

        .empty-state h3 {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 14px;
            max-width: 360px;
            margin: 0 auto;
            line-height: 1.65;
        }

        /* ── Animations ── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left">
            <div class="tag">
                <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
                Instagram Analytics
            </div>
            <h1>Laporan Analisis Pola FYP</h1>
            <p>Di-generate otomatis berdasarkan <strong style="color:var(--text-dim)"><?= $totalData ?></strong> data postingan terbaru.</p>
        </div>
        <a href="<?= base_url('/') ?>" class="btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke Form
        </a>
    </div>

    <!-- Summary Metrics -->
    <div class="summary-grid">
        <div class="summary-card blue">
            <div class="card-icon icon-blue">📊</div>
            <div class="label">Total Data Dianalisis</div>
            <div class="value"><?= $totalData ?><span>Postingan</span></div>
        </div>
        <div class="summary-card green">
            <div class="card-icon icon-green">🎯</div>
            <div class="label">Tembus Target (&gt;200 Likes)</div>
            <div class="value"><?= $suksesData ?><span>Postingan</span></div>
        </div>
        <div class="summary-card yellow">
            <div class="card-icon icon-yellow">🏆</div>
            <div class="label">Rekor Interaksi Tertinggi</div>
            <div class="value"><?= number_format($rekorLikes, 0, ',', '.') ?><span>Likes</span></div>
        </div>
    </div>

    <?php if($suksesData > 0): ?>

    <!-- Insight Cards -->
    <div class="insight-grid">
        <div class="insight-card c1">
            <div class="insight-num">Format Dominan</div>
            <h3><?= esc($formatSukses) ?></h3>
            <p>Sebagian besar postingan yang berhasil tembus algoritma FYP menggunakan format ini. Audiens merespon dengan sangat baik.</p>
        </div>
        <div class="insight-card c2">
            <div class="insight-num">Hook Paling Ampuh</div>
            <h3><?= esc($hookSukses) ?></h3>
            <p>Pancingan 3 detik pertama ini paling banyak membuat audiens berhenti scroll dan bertahan menonton hingga selesai.</p>
        </div>
        <div class="insight-card c3">
            <div class="insight-num">Tema Terfavorit</div>
            <h3><?= esc($temaSukses) ?></h3>
            <p>Algoritma secara konsisten merekomendasikan kontenmu ke audiens luas saat membahas tema ini.</p>
        </div>
    </div>

    <!-- Formula Card -->
    <div class="formula-card">
        <div class="formula-badge">🎯 Formula FYP Otomatis</div>
        <h2>Resep Konten Terbaikmu Saat Ini</h2>
        <p class="formula-text">
            Untuk memperbesar peluang masuk FYP, buatlah konten dengan format
            <span class="pill pill-blue"><?= esc($formatSukses) ?></span>
            yang membahas tema
            <span class="pill pill-purple"><?= esc($temaSukses) ?></span>,
            dan pastikan di awal video menggunakan elemen hook
            <span class="pill pill-pink"><?= esc($hookSukses) ?></span>.
        </p>
    </div>

    <?php else: ?>

    <!-- Empty State -->
    <div class="empty-state">
        <div class="emoji">📈</div>
        <h3>Data Masih Terkumpul</h3>
        <p>Analisis pola FYP belum dapat ditampilkan karena belum ada postingan yang mencapai lebih dari 200 Likes. Terus posting dan kumpulkan data!</p>
    </div>

    <?php endif; ?>

</div>

</body>
</html>