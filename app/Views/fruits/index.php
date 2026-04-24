<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card-table">
    <div class="card-table-header">
        <h5><i class="bi bi-box-seam-fill me-2"></i>Daftar Buah</h5>
        <a href="<?= base_url('fruits/create') ?>" class="btn btn-primary" id="btn-tambah-buah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buah
        </a>
    </div>

    <?php if (empty($fruits)): ?>
        <div class="empty-state">
            <i class="bi bi-box d-block"></i>
            <p>Belum ada data buah. Klik tombol "Tambah Buah" untuk memulai.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table" id="table-fruits">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Nama Buah</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th style="width:100px" class="text-center">Stok</th>
                        <th style="width:220px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($fruits as $fruit): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= esc($fruit['nama_buah']) ?></strong></td>
                            <td class="harga">Rp <?= number_format($fruit['harga_beli'], 0, ',', '.') ?></td>
                            <td class="harga">Rp <?= number_format($fruit['harga_jual'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php
                                    $stokClass = '';
                                    if ($fruit['stok'] == 0) $stokClass = 'empty';
                                    elseif ($fruit['stok'] <= 10) $stokClass = 'low';
                                ?>
                                <span class="stok-badge <?= $stokClass ?>"><?= $fruit['stok'] ?></span>
                            </td>
                            <td class="text-center">
                                <!-- Stock Buttons -->
                                <button type="button" class="btn btn-stock btn-stock-in me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#stockModal"
                                        data-id="<?= $fruit['id'] ?>"
                                        data-nama="<?= esc($fruit['nama_buah']) ?>"
                                        data-jenis="masuk"
                                        title="Stok Masuk"
                                        id="btn-stock-in-<?= $fruit['id'] ?>">+</button>

                                <button type="button" class="btn btn-stock btn-stock-out me-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#stockModal"
                                        data-id="<?= $fruit['id'] ?>"
                                        data-nama="<?= esc($fruit['nama_buah']) ?>"
                                        data-jenis="keluar"
                                        title="Stok Keluar"
                                        id="btn-stock-out-<?= $fruit['id'] ?>">−</button>

                                <!-- Edit -->
                                <a href="<?= base_url('fruits/edit/' . $fruit['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary me-1"
                                   title="Edit"
                                   id="btn-edit-<?= $fruit['id'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Delete -->
                                <form action="<?= base_url('fruits/delete/' . $fruit['id']) ?>" method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Hapus buah <?= esc($fruit['nama_buah']) ?>?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            id="btn-delete-<?= $fruit['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Stock Update Modal -->
<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="stockForm" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="jenis" id="stockJenis">

                <div class="modal-header">
                    <h5 class="modal-title" id="stockModalTitle">Update Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-3" style="font-size:14px; color:#7f8c8d;">
                        Buah: <strong id="stockNamaBuah">-</strong>
                    </p>

                    <div class="mb-3">
                        <label for="stockJumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="stockJumlah" name="jumlah"
                               min="1" value="1" required>
                    </div>

                    <div class="mb-0">
                        <label for="stockKeterangan" class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                        <input type="text" class="form-control" id="stockKeterangan" name="keterangan"
                               placeholder="Contoh: Beli dari supplier">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary" id="btn-submit-stock">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Handle stock modal data population
    const stockModal = document.getElementById('stockModal');
    if (stockModal) {
        stockModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const jenis = button.getAttribute('data-jenis');

            document.getElementById('stockNamaBuah').textContent = nama;
            document.getElementById('stockJenis').value = jenis;
            document.getElementById('stockJumlah').value = 1;
            document.getElementById('stockKeterangan').value = '';

            // Update form action
            document.getElementById('stockForm').action = '<?= base_url('fruits/update-stock/') ?>' + id;

            // Update title
            const title = jenis === 'masuk' ? '↑ Stok Masuk' : '↓ Stok Keluar';
            document.getElementById('stockModalTitle').textContent = title;

            // Update button style
            const submitBtn = document.getElementById('btn-submit-stock');
            if (jenis === 'masuk') {
                submitBtn.className = 'btn btn-sm btn-primary';
                submitBtn.innerHTML = '<i class="bi bi-plus-circle me-1"></i> Tambah Stok';
            } else {
                submitBtn.className = 'btn btn-sm btn-danger';
                submitBtn.innerHTML = '<i class="bi bi-dash-circle me-1"></i> Kurangi Stok';
            }
        });
    }
</script>
<?= $this->endSection() ?>
