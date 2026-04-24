<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Inventori Buah Sederhana">
    <title><?= esc($title ?? 'Inventori Buah') ?> — Inventori Buah</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #27ae60;
            --primary-dark: #1e8449;
            --primary-light: #d5f5e3;
            --secondary: #2c3e50;
            --bg-body: #f0f2f5;
            --bg-card: #ffffff;
            --border-color: #e0e0e0;
            --text-primary: #2c3e50;
            --text-secondary: #7f8c8d;
            --sidebar-width: 260px;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--secondary);
            color: #fff;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand-icon {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 16px;
            line-height: 1.3;
        }

        .sidebar-brand small {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            font-weight: 400;
        }

        .sidebar-nav {
            padding: 16px 0;
        }

        .sidebar-label {
            padding: 8px 20px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255,255,255,0.35);
            font-weight: 600;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.06);
        }

        .sidebar-link.active {
            color: #fff;
            background-color: rgba(39, 174, 96, 0.15);
            border-left-color: var(--primary);
        }

        .sidebar-link i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-bar {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .top-bar h4 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
        }

        .top-bar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .top-bar-user i {
            font-size: 20px;
            color: var(--primary);
        }

        .content-area {
            padding: 28px 32px;
        }

        /* ===== CARDS ===== */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-card-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .stat-card-icon.green {
            background-color: var(--primary-light);
            color: var(--primary);
        }

        .stat-card-icon.blue {
            background-color: #dbeafe;
            color: #2563eb;
        }

        .stat-card-icon.orange {
            background-color: #fef3c7;
            color: #d97706;
        }

        .stat-card-info h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .stat-card-info p {
            margin: 0;
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* ===== TABLE ===== */
        .card-table {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
        }

        .card-table-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-table-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 16px;
        }

        .table {
            margin: 0;
            font-size: 14px;
        }

        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            padding: 12px 16px;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 6px;
        }

        .btn-stock {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            border: 2px solid;
        }

        .btn-stock-in {
            color: var(--primary);
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .btn-stock-in:hover {
            background: var(--primary);
            color: #fff;
        }

        .btn-stock-out {
            color: #e74c3c;
            border-color: #e74c3c;
            background: #fdecea;
        }

        .btn-stock-out:hover {
            background: #e74c3c;
            color: #fff;
        }

        /* ===== BADGES ===== */
        .badge-masuk {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 600;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 6px;
        }

        .badge-keluar {
            background-color: #fdecea;
            color: #c0392b;
            font-weight: 600;
            font-size: 12px;
            padding: 5px 12px;
            border-radius: 6px;
        }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.12);
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        /* ===== ALERT ===== */
        .alert {
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            border: none;
        }

        /* ===== MODAL ===== */
        .modal-content {
            border-radius: 14px;
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 20px 24px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 16px 24px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
            }
        }

        /* ===== STOK DISPLAY ===== */
        .stok-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            background-color: #f0f2f5;
            color: var(--text-primary);
        }

        .stok-badge.low {
            background-color: #fef3c7;
            color: #92400e;
        }

        .stok-badge.empty {
            background-color: #fdecea;
            color: #991b1b;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.4;
        }

        .empty-state p {
            font-size: 15px;
            margin: 0;
        }

        /* ===== HARGA ===== */
        .harga {
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-apple"></i>
            </div>
            <div>
                <h5>Inventori Buah</h5>
                <small>Sistem Pencatatan Stok</small>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-label">Menu Utama</div>

            <a href="<?= base_url('dashboard') ?>" class="sidebar-link <?= ($title ?? '') === 'Dashboard' ? 'active' : '' ?>" id="nav-dashboard">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= base_url('fruits') ?>" class="sidebar-link <?= in_array($title ?? '', ['Data Buah', 'Tambah Buah Baru', 'Edit Buah']) ? 'active' : '' ?>" id="nav-fruits">
                <i class="bi bi-box-seam-fill"></i>
                <span>Data Buah</span>
            </a>

            <a href="<?= base_url('stock-logs') ?>" class="sidebar-link <?= ($title ?? '') === 'Riwayat Stok' ? 'active' : '' ?>" id="nav-logs">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Stok</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="sidebar-link" id="nav-logout" style="padding: 0; border: none;">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h4><?= esc($title ?? 'Halaman') ?></h4>
            <div class="top-bar-user">
                <i class="bi bi-person-circle"></i>
                <span><?= esc(auth()->user()->username ?? 'Admin') ?></span>
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
