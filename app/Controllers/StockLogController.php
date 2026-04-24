<?php

namespace App\Controllers;

use App\Models\StockLogModel;

class StockLogController extends BaseController
{
    public function index()
    {
        $stockLogModel = new StockLogModel();

        $data = [
            'title' => 'Riwayat Stok',
            'logs'  => $stockLogModel->getLogsWithFruit(100),
        ];

        return view('stock_logs/index', $data);
    }
}
