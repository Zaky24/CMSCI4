<?php

namespace App\Models;

use CodeIgniter\Model;

class StockLogModel extends Model
{
    protected $table            = 'stock_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['fruit_id', 'jenis_transaksi', 'jumlah', 'keterangan'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    /**
     * Get all logs with fruit name, ordered by newest first
     */
    public function getLogsWithFruit(int $limit = 50)
    {
        return $this->select('stock_logs.*, fruits.nama_buah')
                    ->join('fruits', 'fruits.id = stock_logs.fruit_id', 'left')
                    ->orderBy('stock_logs.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
