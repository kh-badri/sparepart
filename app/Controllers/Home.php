<?php

namespace App\Controllers;

use App\Models\DatasetSparepartModel;
use App\Models\AturanAprioriModel;
use App\Models\HistoryModel;

class Home extends BaseController
{
    public function index()
    {
        // Inisialisasi semua model
        $datasetModel = new DatasetSparepartModel();
        $aturanModel  = new AturanAprioriModel();
        $historyModel = new HistoryModel();

        // Ambil data statistik
        $totalDataset = $datasetModel->countAllResults();
        $totalAturan  = $aturanModel->countAllResults();
        $totalHistory = $historyModel->countAllResults();

        $data = [
            'title'         => 'Dashboard',
            'active_menu'   => 'home',
            'total_dataset' => $totalDataset,
            'total_aturan'  => $totalAturan,
            'total_history' => $totalHistory,
        ];

        return view('home/index', $data);
    }
}