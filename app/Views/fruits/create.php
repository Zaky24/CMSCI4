<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-table">
    <div class="card-table-header">
        <h5><i class="bi bi-plus-circle me-2"></i>Tambah Buah Baru</h5>
        <a href="<?= base_url('fruits') ?>" class="btn btn-outline-secondary btn-sm" id="btn-back-fruits">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div style="padding: 24px;">
        <form action="<?= base_url('fruits/store') ?>" method="POST" id="form-create-fruit">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="nama_buah" class="form-label">Nama Buah</label>
                    <input type="text" class="form-control" id="nama_buah" name="nama_buah"
                           value="<?= old('nama_buah') ?>" placeholder="Contoh: Apel Fuji" required>
                </div>

                <div class="col-md-6">
                    <label for="harga_beli" class="form-label">Harga Beli (Rp)</label>
                    <input type="number" class="form-control" id="harga_beli" name="harga_beli"
                           value="<?= old('harga_beli') ?>" placeholder="0" min="0" required>
                </div>

                <div class="col-md-6">
                    <label for="harga_jual" class="form-label">Harga Jual (Rp)</label>
                    <input type="number" class="form-control" id="harga_jual" name="harga_jual"
                           value="<?= old('harga_jual') ?>" placeholder="0" min="0" required>
                </div>

                <div class="col-md-6">
                    <label for="stok" class="form-label">Stok Awal</label>
                    <input type="number" class="form-control" id="stok" name="stok"
                           value="<?= old('stok', 0) ?>" placeholder="0" min="0" required>
                </div>

                <div class="col-12" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-primary" id="btn-submit-create">
                        <i class="bi bi-check-lg me-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
