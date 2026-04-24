<?php

namespace App\Controllers;

use App\Models\FruitModel;
use App\Models\StockLogModel;

class FruitController extends BaseController
{
    protected $fruitModel;
    protected $stockLogModel;

    public function __construct()
    {
        $this->fruitModel    = new FruitModel();
        $this->stockLogModel = new StockLogModel();
    }

    /**
     * Display list of all fruits
     */
    public function index()
    {
        $data = [
            'title'  => 'Data Buah',
            'fruits' => $this->fruitModel->orderBy('nama_buah', 'ASC')->findAll(),
        ];

        return view('fruits/index', $data);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Buah Baru',
        ];

        return view('fruits/create', $data);
    }

    /**
     * Store new fruit
     */
    public function store()
    {
        $rules = [
            'nama_buah'  => 'required|min_length[2]|max_length[100]',
            'harga_beli' => 'required|integer|greater_than_equal_to[0]',
            'harga_jual' => 'required|integer|greater_than_equal_to[0]',
            'stok'       => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $stokAwal = (int) $this->request->getPost('stok');

        $this->fruitModel->save([
            'nama_buah'  => $this->request->getPost('nama_buah'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga_jual' => $this->request->getPost('harga_jual'),
            'stok'       => $stokAwal,
        ]);

        // Log stok awal jika > 0
        if ($stokAwal > 0) {
            $this->stockLogModel->save([
                'fruit_id'         => $this->fruitModel->getInsertID(),
                'jenis_transaksi'  => 'masuk',
                'jumlah'           => $stokAwal,
                'keterangan'       => 'Stok awal',
            ]);
        }

        return redirect()->to('/fruits')->with('success', 'Buah berhasil ditambahkan!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $fruit = $this->fruitModel->find($id);

        if (! $fruit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Buah dengan ID $id tidak ditemukan.");
        }

        $data = [
            'title' => 'Edit Buah',
            'fruit' => $fruit,
        ];

        return view('fruits/edit', $data);
    }

    /**
     * Update fruit data (nama & harga only, stok via updateStock)
     */
    public function update($id)
    {
        $fruit = $this->fruitModel->find($id);

        if (! $fruit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Buah dengan ID $id tidak ditemukan.");
        }

        $rules = [
            'nama_buah'  => 'required|min_length[2]|max_length[100]',
            'harga_beli' => 'required|integer|greater_than_equal_to[0]',
            'harga_jual' => 'required|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->fruitModel->update($id, [
            'nama_buah'  => $this->request->getPost('nama_buah'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'harga_jual' => $this->request->getPost('harga_jual'),
        ]);

        return redirect()->to('/fruits')->with('success', 'Data buah berhasil diperbarui!');
    }

    /**
     * Delete a fruit
     */
    public function delete($id)
    {
        $fruit = $this->fruitModel->find($id);

        if (! $fruit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Buah dengan ID $id tidak ditemukan.");
        }

        $this->fruitModel->delete($id);

        return redirect()->to('/fruits')->with('success', 'Buah berhasil dihapus!');
    }

    /**
     * Update stock (masuk/keluar)
     */
    public function updateStock($id)
    {
        $fruit = $this->fruitModel->find($id);

        if (! $fruit) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Buah dengan ID $id tidak ditemukan.");
        }

        $jenis  = $this->request->getPost('jenis');
        $jumlah = (int) $this->request->getPost('jumlah');
        $keterangan = $this->request->getPost('keterangan') ?? '';

        if ($jumlah <= 0) {
            return redirect()->back()->with('error', 'Jumlah harus lebih dari 0.');
        }

        if ($jenis === 'keluar' && $jumlah > $fruit['stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi! Stok saat ini: ' . $fruit['stok']);
        }

        // Update stok
        $newStok = ($jenis === 'masuk')
            ? $fruit['stok'] + $jumlah
            : $fruit['stok'] - $jumlah;

        $this->fruitModel->update($id, ['stok' => $newStok]);

        // Log transaksi
        $this->stockLogModel->save([
            'fruit_id'        => $id,
            'jenis_transaksi' => $jenis,
            'jumlah'          => $jumlah,
            'keterangan'      => $keterangan,
        ]);

        $label = ($jenis === 'masuk') ? 'ditambah' : 'dikurangi';
        return redirect()->to('/fruits')->with('success', "Stok {$fruit['nama_buah']} berhasil {$label} sebanyak {$jumlah}.");
    }
}
