<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-table">
    <div class="card-table-header">
        <h5><i class="bi bi-pencil me-2"></i>Edit Buah</h5>
        <a href="<?= base_url('fruits') ?>" class="btn btn-outline-secondary btn-sm" id="btn-back-fruits">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div style="padding: 24px;">
        <form action="<?= base_url('fruits/update/' . $fruit['id']) ?>" method="POST" id="form-edit-fruit">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="nama_buah" class="form-label">Nama Buah</label>
                    <input type="text" class="form-control" id="nama_buah" name="nama_buah"
                           value="<?= old('nama_buah', $fruit['nama_buah']) ?>" placeholder="Contoh: Apel Fuji" required>
                </div>

                <div class="col-md-6">
                    <label for="harga_beli" class="form-label">Harga Beli (Rp)</label>
                    <input type="number" class="form-control" id="harga_beli" name="harga_beli"
                           value="<?= old('harga_beli', $fruit['harga_beli']) ?>" placeholder="0" min="0" required>
                </div>

                <div class="col-md-6">
                    <label for="harga_jual" class="form-label">Harga Jual (Rp)</label>
                    <input type="number" class="form-control" id="harga_jual" name="harga_jual"
                           value="<?= old('harga_jual', $fruit['harga_jual']) ?>" placeholder="0" min="0" required>
                </div>

                <div class="col-md-6">
                    <div class="stat-card" style="padding: 16px 20px;">
                        <div class="stat-card-icon green" style="width:40px; height:40px; font-size:18px;">
                            <i class="bi bi-stack"></i>
                        </div>
                        <div class="stat-card-info">
                            <h3 style="font-size:22px;"><?= esc($fruit['stok']) ?></h3>
                            <p>Stok Saat Ini</p>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size:12px;">
                        <i class="bi bi-info-circle me-1"></i>Stok diubah melalui tombol +/- di halaman Data Buah
                    </small>
                </div>

                <div class="col-12" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" id="btn-submit-edit">
                        <i class="bi bi-check-lg me-1"></i> Perbarui
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
