<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HistoryModel;

class History extends BaseController
{
    protected $historyModel;

    public function __construct()
    {
        $this->historyModel = new HistoryModel();
    }

    /**
     * Menampilkan halaman history
     */
    public function index()
    {
        $data = [
            'title'       => 'History Rekomendasi',
            'active_menu' => 'history',
            'history'     => $this->historyModel->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('history/index', $data);
    }

    /**
     * [BARU] Menghapus satu item history berdasarkan ID
     */
    public function delete($id = null)
    {
        if (!is_numeric($id) || $id === null) {
            return redirect()->to('/history')->with('error', 'ID history tidak valid.');
        }

        $data = $this->historyModel->find($id);
        if ($data) {
            $this->historyModel->delete($id);
            return redirect()->to('/history')->with('success', 'Data history berhasil dihapus.');
        }
        return redirect()->to('/history')->with('error', 'Data history tidak ditemukan.');
    }

    /**
     * [BARU] Menghapus semua data dari tabel history.
     */
    public function hapusSemua()
    {
        try {
            $countBefore = $this->historyModel->countAllResults();
            if ($countBefore == 0) {
                return redirect()->to('/history')->with('info', 'Tidak ada data history untuk dihapus.');
            }

            $this->historyModel->emptyTable(); // TRUNCATE
            return redirect()->to('/history')->with('success', "Semua data history ({$countBefore} baris) berhasil dihapus.");
        
        } catch (\Exception $e) {
            log_message('error', 'Error hapusSemua history: ' . $e->getMessage());
            return redirect()->to('/history')->with('error', 'Gagal menghapus data history: ' . $e->getMessage());
        }
    }
}