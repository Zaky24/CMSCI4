<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-table">
    <div class="card-table-header">
        <h5><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi Stok</h5>
    </div>

    <?php if (empty($logs)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox d-block"></i>
            <p>Belum ada riwayat transaksi stok.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table" id="table-stock-logs">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Tanggal</th>
                        <th>Nama Buah</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $no++ ?></td>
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
