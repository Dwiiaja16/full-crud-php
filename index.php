<?php
session_start();
include 'config/app.php';

// 1. Query Grafik Jumlah Mahasiswa per Program Studi (prodi)
$query_prodi = mysqli_query($db, "SELECT prodi, COUNT(*) AS total FROM mahasiswa GROUP BY prodi");
$label_prodi = [];
$total_prodi = [];

while ($row = mysqli_fetch_assoc($query_prodi)) {
    $label_prodi[] = $row['prodi'];
    $total_prodi[] = (int) $row['total'];
}

// 2. Query Grafik Jumlah Mahasiswa per Jenis Kelamin (jk)
$query_jk = mysqli_query($db, "SELECT jk, COUNT(*) AS total FROM mahasiswa GROUP BY jk");
$label_jk = [];
$total_jk = [];

while ($row = mysqli_fetch_assoc($query_jk)) {
    $label_jk[] = ucwords(strtolower($row['jk']));
    $total_jk[] = (int) $row['total'];
}

// 3. Hitung ringkasan total data untuk informasi di halaman depan
$jml_mahasiswa = count(select("SELECT * FROM mahasiswa"));
$jml_barang    = count(select("SELECT * FROM barang"));
$jml_pegawai   = count(select("SELECT * FROM pegawai"));

// Tentukan tujuan dashboard jika user sudah login
$dashboard_url = (isset($_SESSION['level']) && $_SESSION['level'] == 3) ? 'mahasiswa.php' : 'barang.php';
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PortalData — Portal Data Terbuka Akademik & Inventaris</title>

  <!-- Google Fonts: Plus Jakarta Sans, Inter & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --bg-canvas: #FAFAFA;
      --bg-surface: #FFFFFF;
      --bg-subtle: #F4F4F5;
      --border-hairline: #E4E4E7;
      --border-strong: #D4D4D8;
      --ink-primary: #18181B;
      --ink-secondary: #52525B;
      --ink-muted: #71717A;
      --accent-cobalt: #1D4ED8;
      --accent-cobalt-hover: #1E40AF;
      --accent-cobalt-tint: #EFF6FF;
      --bs-primary: #1D4ED8;
      --bs-primary-rgb: 29, 78, 216;
      --bs-body-bg: #FAFAFA;
      --bs-body-color: #18181B;
      --bs-border-color: #E4E4E7;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--bg-canvas);
      color: var(--ink-primary);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4, h5, .brand-title {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      letter-spacing: -0.025em;
      color: var(--ink-primary);
    }

    .font-mono-tabular {
      font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
      font-variant-numeric: tabular-nums;
    }

    /* Sticky Minimal Navbar */
    .swiss-navbar {
      background-color: rgba(250, 250, 250, 0.94);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border-hairline);
      padding-top: 0.75rem;
      padding-bottom: 0.75rem;
    }

    .swiss-navbar .nav-link {
      color: var(--ink-secondary);
      font-size: 0.875rem;
      font-weight: 500;
      padding: 0.45rem 0.85rem;
      border-radius: 6px;
      transition: color 0.15s ease, background-color 0.15s ease;
    }

    .swiss-navbar .nav-link:hover,
    .swiss-navbar .nav-link:focus-visible {
      color: var(--ink-primary);
      background-color: var(--bg-subtle);
    }

    /* Buttons (Flat, Sharp 1px Framing, Zero Drop Shadow) */
    .btn-cobalt {
      background-color: var(--accent-cobalt);
      border: 1px solid var(--accent-cobalt);
      color: #FFFFFF;
      font-weight: 600;
      font-size: 0.875rem;
      border-radius: 6px;
      padding: 0.55rem 1.1rem;
      transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-cobalt:hover,
    .btn-cobalt:focus-visible {
      background-color: var(--accent-cobalt-hover);
      border-color: var(--accent-cobalt-hover);
      color: #FFFFFF;
    }

    .btn-swiss-outline {
      background-color: var(--bg-surface);
      border: 1px solid var(--border-hairline);
      color: var(--ink-primary);
      font-weight: 600;
      font-size: 0.875rem;
      border-radius: 6px;
      padding: 0.55rem 1.1rem;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .btn-swiss-outline:hover,
    .btn-swiss-outline:focus-visible {
      background-color: var(--bg-subtle);
      border-color: var(--border-strong);
      color: var(--ink-primary);
    }

    /* Swiss Surface Cards */
    .swiss-card {
      background-color: var(--bg-surface);
      border: 1px solid var(--border-hairline);
      border-radius: 8px;
      transition: border-color 0.15s ease;
    }

    .swiss-card-interactive:hover {
      border-color: var(--border-strong);
    }

    /* Section Framing */
    .swiss-section {
      padding-top: 3.75rem;
      padding-bottom: 3.75rem;
      border-bottom: 1px solid var(--border-hairline);
    }

    .hero-section {
      padding-top: 3.5rem;
      padding-bottom: 3.75rem;
      border-bottom: 1px solid var(--border-hairline);
      background-color: var(--bg-canvas);
    }

    .kicker-tag {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--accent-cobalt);
    }

    .kicker-dot {
      width: 6px;
      height: 6px;
      border-radius: 1px;
      background-color: var(--accent-cobalt);
      display: inline-block;
    }

    /* Bento Metric Grid inside Hero Card */
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1px;
      background-color: var(--border-hairline);
      border: 1px solid var(--border-hairline);
      border-radius: 8px;
      overflow: hidden;
    }

    .bento-cell {
      background-color: var(--bg-surface);
      padding: 1.25rem;
    }

    .bento-cell-primary {
      grid-column: span 2;
      background-color: var(--bg-surface);
      padding: 1.35rem 1.25rem;
    }

    .kpi-value {
      font-family: 'JetBrains Mono', monospace;
      font-variant-numeric: tabular-nums;
      font-weight: 700;
      line-height: 1;
      color: var(--ink-primary);
      letter-spacing: -0.03em;
    }

    .kpi-value-lg {
      font-size: 2.5rem;
    }

    .kpi-value-md {
      font-size: 1.85rem;
    }

    /* Chart Wrappers */
    .chart-wrapper {
      position: relative;
      height: 280px;
      width: 100%;
    }

    /* Module Grid Index */
    .module-index {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.75rem;
      font-weight: 600;
      color: var(--accent-cobalt);
      background-color: var(--accent-cobalt-tint);
      border: 1px solid #DBEAFE;
      padding: 0.2rem 0.5rem;
      border-radius: 4px;
      display: inline-block;
    }

    /* Form Controls */
    .swiss-input {
      background-color: var(--bg-canvas);
      border: 1px solid var(--border-hairline);
      border-radius: 6px;
      padding: 0.55rem 0.85rem;
      font-size: 0.9rem;
      color: var(--ink-primary);
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .swiss-input:focus {
      background-color: var(--bg-surface);
      border-color: var(--accent-cobalt);
      box-shadow: none;
      outline: 2px solid rgba(29, 78, 216, 0.15);
    }

    .swiss-input::placeholder {
      color: var(--ink-muted);
    }

    .info-row {
      display: flex;
      align-items: flex-start;
      gap: 0.85rem;
      padding: 0.85rem 0;
      border-top: 1px solid var(--border-hairline);
    }

    .info-row:last-child {
      border-bottom: 1px solid var(--border-hairline);
    }

    .info-icon-box {
      width: 34px;
      height: 34px;
      flex-shrink: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1px solid var(--border-hairline);
      border-radius: 6px;
      background-color: var(--bg-surface);
      color: var(--accent-cobalt);
      font-size: 0.95rem;
    }
  </style>
</head>

<body id="beranda">

  <!-- 1. STICKY NAVBAR -->
  <nav class="navbar navbar-expand-lg swiss-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="#beranda">
        <!-- Custom Geometric SVG Brand Mark -->
        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <rect x="0.5" y="0.5" width="27" height="27" rx="5.5" fill="#18181B" stroke="#18181B"/>
          <rect x="5" y="5" width="7" height="7" rx="1" fill="#FFFFFF"/>
          <rect x="16" y="5" width="7" height="7" rx="1" fill="#1D4ED8"/>
          <rect x="5" y="16" width="7" height="7" rx="1" fill="#1D4ED8"/>
          <rect x="16" y="16" width="7" height="7" rx="1" fill="#FFFFFF"/>
        </svg>
        <span class="brand-title fw-bold fs-6" style="color: var(--ink-primary);">PortalData</span>
      </a>

      <button class="navbar-toggler border px-2 py-1 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPortal"
        aria-controls="navbarPortal" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarPortal">
        <ul class="navbar-nav mx-auto gap-lg-1 mt-2 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="#beranda">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#statistik">Statistik</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#modul">Modul</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#kontak">Kontak</a>
          </li>
        </ul>

        <!-- CONDITIONAL AUTH BUTTONS -->
        <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
          <?php if (isset($_SESSION['login'])) : ?>
            <a class="btn btn-cobalt btn-sm d-inline-flex align-items-center gap-2" href="<?= $dashboard_url; ?>">
              <i class="bi bi-grid-1x2"></i>
              <span>Dashboard (<?= htmlspecialchars($_SESSION['nama']); ?>)</span>
            </a>
            <a class="btn btn-swiss-outline btn-sm d-inline-flex align-items-center gap-1 text-danger" href="logout.php"
              onclick="return confirm('Yakin ingin keluar dari sesi ini?');" title="Keluar" aria-label="Keluar">
              <i class="bi bi-box-arrow-right"></i>
              <span class="d-lg-none">Keluar</span>
            </a>
          <?php else : ?>
            <a class="btn btn-cobalt btn-sm d-inline-flex align-items-center gap-2" href="login.php">
              <i class="bi bi-box-arrow-in-right"></i>
              <span>Masuk Panel</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <!-- 2. DATA-FIRST ASYMMETRIC HERO -->
  <header class="hero-section">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <!-- Left Side: Headline, Description, Actions -->
        <div class="col-lg-7">
          <div class="kicker-tag mb-3">
            <span class="kicker-dot"></span>
            <span>Basis Data Terbuka &bull; Sinkronisasi Langsung</span>
          </div>

          <h1 class="display-5 fw-bold mb-3" style="line-height: 1.12;">
            Portal Data Akademik &amp; Inventaris Terpadu
          </h1>

          <p class="mb-4" style="color: var(--ink-secondary); max-width: 56ch; font-size: 1rem; line-height: 1.65;">
            Akses ringkasan statistik mahasiswa per program studi, komposisi demografi, serta catatan inventaris barang dan kepegawaian langsung dari basis data operasional.
          </p>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="#statistik" class="btn btn-cobalt d-inline-flex align-items-center gap-2">
              <i class="bi bi-bar-chart-line"></i>
              <span>Lihat Statistik</span>
            </a>
            <a href="<?= isset($_SESSION['login']) ? $dashboard_url : 'login.php'; ?>" class="btn btn-swiss-outline d-inline-flex align-items-center gap-2">
              <i class="bi bi-lock"></i>
              <span><?= isset($_SESSION['login']) ? 'Buka Dashboard' : 'Masuk Operator'; ?></span>
            </a>
          </div>
        </div>

        <!-- Right Side: Clean Bento Summary Card -->
        <div class="col-lg-5">
          <div class="swiss-card p-3 p-sm-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="font-mono-tabular text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.06em; color: var(--ink-muted);">
                Ringkasan Entitas Aktif
              </span>
              <span class="font-mono-tabular px-2 py-1 rounded-1" style="font-size: 0.7rem; background-color: var(--accent-cobalt-tint); color: var(--accent-cobalt); border: 1px solid #DBEAFE;">
                MYSQL LIVE
              </span>
            </div>

            <div class="bento-grid">
              <!-- Mahasiswa (Full Width Top Cell) -->
              <div class="bento-cell-primary d-flex justify-content-between align-items-end">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-mortarboard" style="color: var(--accent-cobalt);"></i>
                    <span class="fw-semibold" style="font-size: 0.875rem; color: var(--ink-primary);">Total Mahasiswa</span>
                  </div>
                  <div style="font-size: 0.78rem; color: var(--ink-muted);">Tercatat di tabel mahasiswa</div>
                </div>
                <div class="kpi-value kpi-value-lg" style="color: var(--accent-cobalt);"><?= $jml_mahasiswa; ?></div>
              </div>

              <!-- Barang (Bottom Left Cell) -->
              <div class="bento-cell">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="fw-semibold" style="font-size: 0.825rem; color: var(--ink-secondary);">Barang</span>
                  <i class="bi bi-box-seam" style="color: var(--ink-muted); font-size: 0.9rem;"></i>
                </div>
                <div class="kpi-value kpi-value-md mb-1"><?= $jml_barang; ?></div>
                <div style="font-size: 0.75rem; color: var(--ink-muted);">Aset inventaris</div>
              </div>

              <!-- Pegawai (Bottom Right Cell) -->
              <div class="bento-cell">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="fw-semibold" style="font-size: 0.825rem; color: var(--ink-secondary);">Pegawai</span>
                  <i class="bi bi-person-badge" style="color: var(--ink-muted); font-size: 0.9rem;"></i>
                </div>
                <div class="kpi-value kpi-value-md mb-1"><?= $jml_pegawai; ?></div>
                <div style="font-size: 0.75rem; color: var(--ink-muted);">Staf administrasi</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- 3. ANALYTICS SECTION (CHART.JS) -->
  <section id="statistik" class="swiss-section">
    <div class="container">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
        <div>
          <span class="kicker-tag mb-2">
            <span class="kicker-dot"></span>
            <span>Statistik Publik</span>
          </span>
          <h2 class="h3 fw-bold mb-1">Distribusi Data Mahasiswa</h2>
          <p class="mb-0" style="color: var(--ink-secondary); font-size: 0.925rem;">
            Agregasi otomatis berdasarkan program studi dan jenis kelamin pada basis data aktif.
          </p>
        </div>
        <div class="font-mono-tabular px-2 py-1 rounded-1 align-self-start align-self-md-end"
          style="font-size: 0.75rem; color: var(--ink-secondary); background-color: var(--bg-surface); border: 1px solid var(--border-hairline);">
          Sumber: tabel <span style="color: var(--ink-primary); font-weight: 600;">mahasiswa</span>
        </div>
      </div>

      <div class="row g-4 align-items-stretch">
        <!-- Bar Chart: Program Studi -->
        <div class="col-lg-7">
          <div class="swiss-card p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start pb-3 mb-3 border-bottom">
              <div>
                <h3 class="h6 fw-bold mb-1">Sebaran Program Studi</h3>
                <p class="mb-0" style="font-size: 0.8rem; color: var(--ink-muted);">Jumlah mahasiswa aktif per jurusan</p>
              </div>
              <span class="font-mono-tabular" style="font-size: 0.72rem; color: var(--ink-muted);">BAR CHART</span>
            </div>
            <div class="chart-wrapper mt-auto">
              <canvas id="grafikProdi"></canvas>
            </div>
          </div>
        </div>

        <!-- Doughnut Chart: Jenis Kelamin -->
        <div class="col-lg-5">
          <div class="swiss-card p-4 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start pb-3 mb-3 border-bottom">
              <div>
                <h3 class="h6 fw-bold mb-1">Komposisi Jenis Kelamin</h3>
                <p class="mb-0" style="font-size: 0.8rem; color: var(--ink-muted);">Proporsi rasio mahasiswa terdaftar</p>
              </div>
              <span class="font-mono-tabular" style="font-size: 0.72rem; color: var(--ink-muted);">DONUT CHART</span>
            </div>
            <div class="chart-wrapper mt-auto">
              <canvas id="grafikJk"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. MODULE OVERVIEW (3-COLUMN ARCHITECTURAL GRID) -->
  <section id="modul" class="swiss-section" style="background-color: var(--bg-surface);">
    <div class="container">
      <div class="mb-4" style="max-width: 580px;">
        <span class="kicker-tag mb-2">
          <span class="kicker-dot"></span>
          <span>Struktur Sistem</span>
        </span>
        <h2 class="h3 fw-bold mb-1">Modul Pengelolaan Data</h2>
        <p class="mb-0" style="color: var(--ink-secondary); font-size: 0.925rem;">
          Tiga modul inti yang terpisah berdasarkan tanggung jawab operasional dan level akses pengguna.
        </p>
      </div>

      <div class="row g-3 g-lg-4">
        <div class="col-md-4">
          <div class="swiss-card swiss-card-interactive p-4 h-100" style="background-color: var(--bg-canvas);">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="module-index">01</span>
              <i class="bi bi-people" style="color: var(--ink-muted); font-size: 1.1rem;"></i>
            </div>
            <h3 class="h6 fw-bold mb-2">Data Mahasiswa</h3>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--ink-secondary); line-height: 1.6;">
              Pencatatan biodata, program studi, unggah foto profil, pencarian tabel server-side, serta ekspor dokumen PDF dan Excel.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="swiss-card swiss-card-interactive p-4 h-100" style="background-color: var(--bg-canvas);">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="module-index">02</span>
              <i class="bi bi-upc-scan" style="color: var(--ink-muted); font-size: 1.1rem;"></i>
            </div>
            <h3 class="h6 fw-bold mb-2">Inventaris Barang</h3>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--ink-secondary); line-height: 1.6;">
              Pendataan stok, harga satuan, tanggal pencatatan barang masuk, serta pembuatan barcode otomatis untuk pelabelan aset.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="swiss-card swiss-card-interactive p-4 h-100" style="background-color: var(--bg-canvas);">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="module-index">03</span>
              <i class="bi bi-shield-lock" style="color: var(--ink-muted); font-size: 1.1rem;"></i>
            </div>
            <h3 class="h6 fw-bold mb-2">Manajemen Akun &amp; Role</h3>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--ink-secondary); line-height: 1.6;">
              Pengaturan akun operator dengan pembatasan hak akses bertingkat antara Admin, Operator Barang, dan Operator Mahasiswa.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. COMPACT CONTACT & ADMIN INFO -->
  <section id="kontak" class="swiss-section border-bottom-0">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-start">
        <!-- Left: Admin Info -->
        <div class="col-lg-5">
          <span class="kicker-tag mb-2">
            <span class="kicker-dot"></span>
            <span>Bantuan &amp; Layanan</span>
          </span>
          <h2 class="h3 fw-bold mb-2">Informasi Administrator</h2>
          <p class="mb-4" style="color: var(--ink-secondary); font-size: 0.925rem; line-height: 1.65;">
            Hubungi pengelola sistem untuk permohonan akun operator baru, pembaruan data, atau pelaporan kendala teknis.
          </p>

          <div>
            <div class="info-row">
              <div class="info-icon-box">
                <i class="bi bi-envelope"></i>
              </div>
              <div>
                <div class="fw-semibold" style="font-size: 0.85rem; color: var(--ink-primary);">Surel Resmi</div>
                <div class="font-mono-tabular" style="font-size: 0.82rem; color: var(--ink-secondary);">admin@portaldata.local</div>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon-box">
                <i class="bi bi-clock"></i>
              </div>
              <div>
                <div class="fw-semibold" style="font-size: 0.85rem; color: var(--ink-primary);">Jam Layanan</div>
                <div style="font-size: 0.82rem; color: var(--ink-secondary);">Senin – Jumat, 07.30 – 16.00 WIB</div>
              </div>
            </div>

            <div class="info-row">
              <div class="info-icon-box">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <div class="fw-semibold" style="font-size: 0.85rem; color: var(--ink-primary);">Unit Pengelola</div>
                <div style="font-size: 0.82rem; color: var(--ink-secondary);">Bagian Tata Usaha &amp; Sistem Informasi</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Clean Contact Form -->
        <div class="col-lg-7">
          <div class="swiss-card p-4">
            <h3 class="h6 fw-bold mb-1">Kirim Pesan ke Pengelola</h3>
            <p class="mb-3" style="font-size: 0.82rem; color: var(--ink-muted);">Lengkapi formulir di bawah ini untuk menyampaikan pertanyaan atau permintaan akses.</p>

            <div id="contactNotice" class="d-none mb-3 px-3 py-2 rounded-1"
              style="background-color: var(--accent-cobalt-tint); border: 1px solid #BFDBFE; color: var(--accent-cobalt); font-size: 0.85rem;">
              <i class="bi bi-check-circle me-1"></i>
              Terima kasih, pesan Anda telah dicatat oleh sistem.
            </div>

            <form id="contactForm">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nama" class="form-label fw-semibold" style="font-size: 0.8rem; color: var(--ink-secondary);">Nama Lengkap</label>
                  <input type="text" class="form-control swiss-input" id="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label fw-semibold" style="font-size: 0.8rem; color: var(--ink-secondary);">Alamat Surel</label>
                  <input type="email" class="form-control swiss-input" id="email" placeholder="nama@instansi.ac.id" required>
                </div>
                <div class="col-12">
                  <label for="pesan" class="form-label fw-semibold" style="font-size: 0.8rem; color: var(--ink-secondary);">Isi Pesan</label>
                  <textarea class="form-control swiss-input" id="pesan" rows="3" placeholder="Tuliskan keperluan atau kendala Anda..." required></textarea>
                </div>
                <div class="col-12 d-flex justify-content-end pt-1">
                  <button type="submit" class="btn btn-cobalt d-inline-flex align-items-center gap-2">
                    <i class="bi bi-send"></i>
                    <span>Kirim Pesan</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. MINIMAL SINGLE-ROW FOOTER -->
  <footer class="border-top py-3" style="background-color: var(--bg-surface);">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2" style="font-size: 0.825rem; color: var(--ink-secondary);">
        <span class="brand-title fw-bold" style="color: var(--ink-primary);">PortalData</span>
        <span>&mdash;</span>
        <span>Portal Informasi Akademik &amp; Inventaris</span>
      </div>
      <div class="font-mono-tabular" style="font-size: 0.78rem; color: var(--ink-muted);">
        &copy; <?= date('Y'); ?> PortalData
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // Contact form inline feedback
    document.getElementById('contactForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const notice = document.getElementById('contactNotice');
      notice.classList.remove('d-none');
      this.reset();
    });

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#71717A';

    // 1. Grafik Batang (Program Studi)
    const ctxProdi = document.getElementById('grafikProdi').getContext('2d');
    new Chart(ctxProdi, {
      type: 'bar',
      data: {
        labels: <?= json_encode($label_prodi); ?>,
        datasets: [{
          label: 'Jumlah Mahasiswa',
          data: <?= json_encode($total_prodi); ?>,
          backgroundColor: [
            '#1D4ED8',
            '#18181B',
            '#3B82F6',
            '#52525B',
            '#93C5FD'
          ],
          borderRadius: 4,
          borderSkipped: false,
          maxBarThickness: 44
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: '#18181B',
            titleColor: '#FAFAFA',
            bodyColor: '#E4E4E7',
            borderColor: '#3F3F46',
            borderWidth: 1,
            padding: 10,
            cornerRadius: 6,
            displayColors: true
          }
        },
        scales: {
          x: {
            grid: {
              display: false
            },
            border: {
              color: '#E4E4E7'
            },
            ticks: {
              color: '#52525B',
              font: {
                size: 12,
                weight: '500'
              }
            }
          },
          y: {
            beginAtZero: true,
            border: {
              display: false
            },
            grid: {
              color: '#F4F4F5',
              tickLength: 0
            },
            ticks: {
              stepSize: 1,
              padding: 8,
              color: '#71717A',
              font: {
                family: "'JetBrains Mono', monospace",
                size: 11
              }
            }
          }
        }
      }
    });

    // 2. Grafik Donat (Jenis Kelamin)
    const ctxJk = document.getElementById('grafikJk').getContext('2d');
    new Chart(ctxJk, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode($label_jk); ?>,
        datasets: [{
          label: 'Jumlah Mahasiswa',
          data: <?= json_encode($total_jk); ?>,
          backgroundColor: [
            '#1D4ED8',
            '#18181B',
            '#A1A1AA'
          ],
          borderColor: '#FFFFFF',
          borderWidth: 3,
          hoverOffset: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '66%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              pointStyle: 'rectRounded',
              boxWidth: 10,
              boxHeight: 10,
              padding: 16,
              color: '#52525B',
              font: {
                size: 12,
                weight: '500'
              }
            }
          },
          tooltip: {
            backgroundColor: '#18181B',
            titleColor: '#FAFAFA',
            bodyColor: '#E4E4E7',
            borderColor: '#3F3F46',
            borderWidth: 1,
            padding: 10,
            cornerRadius: 6
          }
        }
      }
    });
  </script>
</body>

</html>
