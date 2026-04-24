<?php

namespace App\Controllers;

use App\Models\FruitModel;
use App\Models\StockLogModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $fruitModel = new FruitModel();
        $stockLogModel = new StockLogModel();

        $data = [
            'title'      => 'Dashboard',
            'totalJenis' => $fruitModel->getTotalJenis(),
            'totalStok'  => $fruitModel->getTotalStok(),
            'recentLogs' => $stockLogModel->getLogsWithFruit(5),
        ];

        return view('dashboard/index', $data);
    }
}
