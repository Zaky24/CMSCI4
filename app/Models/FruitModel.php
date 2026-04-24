<?php

namespace App\Models;

use CodeIgniter\Model;

class FruitModel extends Model
{
    protected $table            = 'fruits';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nama_buah', 'harga_beli', 'harga_jual', 'stok'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'nama_buah'  => 'required|min_length[2]|max_length[100]',
        'harga_beli' => 'required|integer|greater_than_equal_to[0]',
        'harga_jual' => 'required|integer|greater_than_equal_to[0]',
        'stok'       => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'nama_buah' => [
            'required'   => 'Nama buah wajib diisi.',
            'min_length' => 'Nama buah minimal 2 karakter.',
        ],
        'harga_beli' => [
            'required' => 'Harga beli wajib diisi.',
            'integer'  => 'Harga beli harus berupa angka.',
        ],
        'harga_jual' => [
            'required' => 'Harga jual wajib diisi.',
            'integer'  => 'Harga jual harus berupa angka.',
        ],
        'stok' => [
            'required' => 'Stok wajib diisi.',
            'integer'  => 'Stok harus berupa angka.',
        ],
    ];

    /**
     * Get total count of fruits
     */
    public function getTotalJenis(): int
    {
        return $this->countAll();
    }

    /**
     * Get total stock across all fruits
     */
    public function getTotalStok(): int
    {
        $result = $this->selectSum('stok')->first();
        return (int) ($result['stok'] ?? 0);
    }
}
