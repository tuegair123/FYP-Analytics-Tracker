<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Metrik Instagram</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --surface2: #18181f;
            --border: rgba(255,255,255,0.07);
            --border-focus: rgba(251, 113, 133, 0.6);
            --accent: #fb7185;
            --accent2: #c084fc;
            --accent3: #38bdf8;
            --text: #f1f0f5;
            --text-muted: #6b6a7a;
            --text-dim: #9998a8;
            --success: #34d399;
            --radius: 16px;
            --radius-sm: 10px;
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

        /* Background ambient glow */
        body::before {
            content: '';
            position: fixed;
            top: -200px;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 500px;
            background: radial-gradient(ellipse, rgba(192, 132, 252, 0.12) 0%, rgba(251, 113, 133, 0.06) 40%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            max-width: 740px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeDown 0.6s ease both;
        }

        .page-header .tag {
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
            margin-bottom: 18px;
        }

        .page-header h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(26px, 5vw, 38px);
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, #f1f0f5 30%, var(--accent2) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            animation: fadeUp 0.6s ease 0.1s both;
        }

        /* Section */
        .section {
            padding: 28px 32px;
            border-bottom: 1px solid var(--border);
        }

        .section:last-child { border-bottom: none; }

        .section-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }

        .section-num {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .num-pink  { background: rgba(251,113,133,0.15); color: var(--accent); }
        .num-purple { background: rgba(192,132,252,0.15); color: var(--accent2); }
        .num-blue  { background: rgba(56,189,248,0.15); color: var(--accent3); }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: var(--text-dim);
            text-transform: uppercase;
        }

        /* Grid */
        .grid { display: grid; gap: 16px; }
        .cols-2 { grid-template-columns: 1fr 1fr; }
        .cols-3 { grid-template-columns: 1fr 1fr 1fr; }
        .cols-4 { grid-template-columns: repeat(4, 1fr); }
        .col-full { grid-column: 1 / -1; }

        @media (max-width: 580px) {
            .section { padding: 22px 18px; }
            .cols-2, .cols-3, .cols-4 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 380px) {
            .cols-3, .cols-4 { grid-template-columns: 1fr; }
        }

        /* Field */
        .field { display: flex; flex-direction: column; gap: 7px; }

        .field label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-dim);
            letter-spacing: 0.02em;
        }

        .field label.accent-red   { color: var(--accent); }
        .field label.accent-green { color: var(--success); }

        input[type="text"],
        input[type="url"],
        input[type="number"],
        input[type="date"],
        select {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 11px 14px;
            width: 100%;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b6a7a' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 36px;
            cursor: pointer;
        }

        select option { background: #18181f; }

        input:focus, select:focus {
            border-color: var(--border-focus);
            background: #1c1c25;
            box-shadow: 0 0 0 3px rgba(251,113,133,0.08);
        }

        input::placeholder { color: var(--text-muted); }

        /* Metric cards */
        .metric-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 14px;
        }

        .metric-grid-2 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        @media (max-width: 580px) {
            .metric-grid { grid-template-columns: repeat(2, 1fr); }
            .metric-grid-2 { grid-template-columns: repeat(2, 1fr); }
        }

        .metric-field {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 14px 14px 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: border-color 0.2s;
        }

        .metric-field:focus-within {
            border-color: rgba(56,189,248,0.35);
            box-shadow: 0 0 0 3px rgba(56,189,248,0.06);
        }

        .metric-field.repost:focus-within {
            border-color: rgba(251,113,133,0.4);
            box-shadow: 0 0 0 3px rgba(251,113,133,0.08);
        }

        .metric-field.saves:focus-within {
            border-color: rgba(192,132,252,0.4);
            box-shadow: 0 0 0 3px rgba(192,132,252,0.08);
        }

        .metric-field.profile:focus-within {
            border-color: rgba(52,211,153,0.4);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.08);
        }

        .metric-icon {
            font-size: 16px;
            line-height: 1;
        }

        .metric-label {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .metric-label.red    { color: var(--accent); }
        .metric-label.purple { color: var(--accent2); }
        .metric-label.green  { color: var(--success); }

        .metric-field input {
            background: transparent;
            border: none;
            padding: 0;
            font-size: 20px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            color: var(--text);
            width: 100%;
            box-shadow: none;
        }

        .metric-field input:focus {
            border: none;
            box-shadow: none;
            background: transparent;
        }

        /* Alert */
        .alert-success {
            background: rgba(52,211,153,0.1);
            border: 1px solid rgba(52,211,153,0.25);
            color: var(--success);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            font-size: 14px;
            margin: 20px 32px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Submit Area & Buttons */
        .submit-wrap {
            padding: 24px 32px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent2) 100%);
            border: none;
            border-radius: var(--radius-sm);
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 15px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
        }

        .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); opacity: 1; }

        /* Tombol Sekunder (Hasil Analisis) */
        .btn-secondary {
            display: block;
            width: 100%;
            text-align: center;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-dim);
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            color: var(--text);
            border-color: var(--accent3);
            background: rgba(56,189,248,0.05);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 0 32px;
        }

        /* Animations */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Table Styles */
        .table-container {
            margin-top: 40px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px 32px;
            animation: fadeUp 0.6s ease 0.2s both;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        th {
            color: var(--text-dim);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: rgba(255,255,255,0.02);
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.03); }

        .btn-link-ig {
            background: rgba(192,132,252,0.1);
            color: var(--accent2);
            border: 1px solid rgba(192,132,252,0.25);
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s;
            display: inline-block;
            margin-right: 6px;
        }

        .btn-link-ig:hover {
            background: var(--accent2);
            color: #fff;
        }

        .btn-delete {
            background: rgba(251,113,133,0.1);
            color: var(--accent);
            border: 1px solid rgba(251,113,133,0.25);
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: all 0.2s;
        }

        .btn-delete:hover {
            background: var(--accent);
            color: #fff;
        }

    </style>
</head>
<body>

<div class="wrapper">

    <!-- Header -->
    <div class="page-header">
        <div class="tag">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
            Instagram Analytics
        </div>
        <h1>Input Metrik Postingan</h1>
        <p>Catat performa konten FYP Instagram kamu secara detail</p>
    </div>

    <!-- Card -->
    <div class="card">

        <?php if(session()->getFlashdata('success')): ?>
        <div class="alert-success">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            <?= session()->getFlashdata('success') ?>
        </div>
        <?php endif; ?>

        <!-- Perbaikan Tag Form di sini -->
        <form action="<?= base_url('store') ?>" method="post">

            <!-- Section 1: Metadata -->
            <div class="section">
                <div class="section-label">
                    <div class="section-num num-pink">1</div>
                    <span class="section-title">Metadata Konten</span>
                </div>

                <div class="grid" style="gap: 16px;">
                    <div class="field col-full">
                        <label>URL Postingan</label>
                        <input type="url" name="post_url" required placeholder="https://instagram.com/p/...">
                    </div>

                    <div class="grid cols-2" style="gap:16px; grid-column: 1/-1;">
                        <div class="field">
                            <label>Tipe Postingan</label>
                            <select name="post_type" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Reels">Reels</option>
                                <option value="Carousel">Carousel</option>
                                <option value="Single Image">Single Image</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Tema Postingan</label>
                            <select name="post_theme" required>
                                <option value="">-- Pilih Tema --</option>
                                <option value="Gunung">Gunung</option>
                                <option value="Laut">Laut</option>
                                <option value="Air Terjun">Air Terjun</option>
                                <option value="Lokasi Tertentu">Lokasi Tertentu</option>
                                <option value="Other">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid cols-2" style="gap:16px; grid-column: 1/-1;">
                        <div class="field">
                            <label>Tanggal Upload</label>
                            <input type="date" name="upload_date" required>
                        </div>
                        <div class="field">
                            <label>Durasi (Detik) — Khusus Reels</label>
                            <input type="number" name="duration_seconds" placeholder="Kosongkan jika bukan video">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Hook & Audio -->
            <div class="section">
                <div class="section-label">
                    <div class="section-num num-purple">2</div>
                    <span class="section-title">Hook & Audio</span>
                </div>

                <div class="grid cols-2">
                    <div class="field">
                        <label>Tipe Hook (3 Detik Pertama)</label>
                        <select name="hook_type" required>
                            <option value="">-- Pilih Hook --</option>
                            <option value="Question">Pertanyaan Memicu Diskusi</option>
                            <option value="Controversial">Pernyataan Kontroversial / Berani</option>
                            <option value="Curiosity">Memancing Rasa Penasaran</option>
                            <option value="Visual Action">Aksi Visual (Pergerakan Cepat)</option>
                            <option value="Informasi">Informasi</option>
                            <option value="None">Tidak Ada Hook</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Tipe Audio</label>
                        <select name="audio_type" required>
                            <option value="">-- Pilih Audio --</option>
                            <option value="Trending/Viral">Trending / Viral Audio</option>
                            <option value="Original Voiceover">Original Voiceover (Suara Asli)</option>
                            <option value="Instrumental">Instrumental / BGM Saja</option>
                            <option value="Lagu Random">Lagu Random</option>
                            <option value="None">Tidak Ada Audio</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 3: Metrics -->
            <div class="section">
                <div class="section-label">
                    <div class="section-num num-blue">3</div>
                    <span class="section-title">Metrik Interaksi</span>
                </div>

                <!-- Row 1: Views, Likes, Comments, Shares -->
                <div class="metric-grid">
                    <div class="metric-field">
                        <span class="metric-icon">👁️</span>
                        <span class="metric-label">Views</span>
                        <input type="number" name="views_count" value="0">
                    </div>
                    <div class="metric-field">
                        <span class="metric-icon">❤️</span>
                        <span class="metric-label">Likes</span>
                        <input type="number" name="likes_count" value="0">
                    </div>
                    <div class="metric-field">
                        <span class="metric-icon">💬</span>
                        <span class="metric-label">Comments</span>
                        <input type="number" name="comments_count" value="0">
                    </div>
                    <div class="metric-field">
                        <span class="metric-icon">↗️</span>
                        <span class="metric-label">Shares</span>
                        <input type="number" name="shares_count" value="0">
                    </div>
                </div>

                <!-- Row 2: Reposts, Saves, Profile Visits -->
                <div class="metric-grid-2">
                    <div class="metric-field repost">
                        <span class="metric-icon">🔁</span>
                        <span class="metric-label red">Reposts</span>
                        <input type="number" name="reposts_count" value="0">
                    </div>
                    <div class="metric-field saves">
                        <span class="metric-icon">🔖</span>
                        <span class="metric-label purple">Saves</span>
                        <input type="number" name="saves_count" value="0">
                    </div>
                    <div class="metric-field profile">
                        <span class="metric-icon">👤</span>
                        <span class="metric-label green">Profile Visits</span>
                        <input type="number" name="profile_visits" value="0">
                    </div>
                </div>
            </div>

            <!-- Submit Area dengan Tombol Tambahan -->
            <div class="submit-wrap">
                <button type="submit" class="btn-submit">Simpan Data ke Database →</button>
                <a href="<?= base_url('analisis') ?>" class="btn-secondary">📊 Lihat Hasil Analisis Pola FYP</a>
            </div>

        </form>
    </div>

    <!-- ... (kode penutup .card kamu sebelumnya) ... -->
    </div> 

    <!-- Bagian Tabel Data Terbaru -->
    <!-- Bagian Tabel Data Terbaru -->
    <div class="table-container">
        <div class="table-header">
            <span class="table-title">Riwayat Input Data</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tgl Upload</th>
                        <th>Tipe</th>
                        <th>Tema</th>
                        <th>Likes</th>
                        <th>Shares</th>
                        <th>Saves</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($posts) && is_array($posts)): ?>
                        <?php foreach($posts as $post): ?>
                        <tr>
                            <td><?= esc($post['upload_date']) ?></td>
                            <td><?= esc($post['post_type']) ?></td>
                            <td><?= esc($post['post_theme']) ?></td>
                            <td><?= number_format($post['likes_count'], 0, ',', '.') ?></td>
                            <td><?= number_format($post['shares_count'], 0, ',', '.') ?></td>
                            <td><?= number_format($post['saves_count'], 0, ',', '.') ?></td>
                            <td style="white-space: nowrap;">
                                <!-- Tombol Link IG (Hanya muncul jika URL diisi) -->
                                <?php if(!empty($post['post_url'])): ?>
                                    <a href="<?= esc($post['post_url']) ?>" target="_blank" class="btn-link-ig">Lihat IG</a>
                                <?php endif; ?>
                                
                                <!-- Tombol Hapus -->
                                <a href="<?= base_url('delete/'.$post['id']) ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data metrik ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-dim); padding: 30px;">Belum ada data metrik yang diinput.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div> <!-- Ini adalah penutup dari <div class="wrapper"> -->

</div>

</body>
</html>