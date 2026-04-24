<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon green">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div class="stat-card-info">
                <h3 id="stat-total-jenis"><?= esc($totalJenis) ?></h3>
                <p>Total Jenis Buah</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon blue">
                <i class="bi bi-stack"></i>
            </div>
            <div class="stat-card-info">
                <h3 id="stat-total-stok"><?= number_format($totalStok, 0, ',', '.') ?></h3>
                <p>Total Keseluruhan Stok</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card-table">
    <div class="card-table-header">
        <h5><i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir</h5>
        <a href="<?= base_url('stock-logs') ?>" class="btn btn-outline-primary btn-sm" id="btn-see-all-logs">
            Lihat Semua
        </a>
    </div>

    <?php if (empty($recentLogs)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox d-block"></i>
            <p>Belum ada aktivitas transaksi stok.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table" id="table-recent-logs">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Buah</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                            <td><strong><?= esc($log['nama_buah'] ?? 'Dihapus') ?></strong></td>
                            <td>
                                <span class="badge-<?= $log['jenis_transaksi'] ?>">
                                    <?= $log['jenis_transaksi'] === 'masuk' ? '↑ Masuk' : '↓ Keluar' ?>
                                </span>
                            </td>
                            <td><strong><?= esc($log['jumlah']) ?></strong></td>
                            <td><?= esc($log['keterangan'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
