<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AturanAprioriModel;

class Analisis extends BaseController
{
    protected $aturanModel;

    public function __construct()
    {
        $this->aturanModel = new AturanAprioriModel();
    }

    /**
     * Menampilkan halaman form analisis dan hasil (jika ada)
     */
    public function index()
    {
        $data = [
            'title'       => 'Analisis Apriori',
            'active_menu' => 'analisis',
            // Ambil aturan yang tersimpan, urutkan berdasarkan confidence tertinggi
            'aturan'      => $this->aturanModel->orderBy('confidence', 'DESC')->findAll(),
            // Ambil parameter dari flashdata (jika ada)
            'last_params' => session()->getFlashdata('last_params') 
        ];
        return view('analisis/index', $data);
    }

    /**
     * Menerima form, memanggil Python, dan me-redirect kembali
     */
    public function proses()
    {
        // 1. Validasi Input Form
        // [PERBAIKAN] Mengganti 'less_than_or_equal_to' menjadi 'less_than_equal_to'
        $rules = [
            'min_support'    => 'required|numeric|greater_than[0]|less_than_equal_to[1]',
            'min_confidence' => 'required|numeric|greater_than[0]|less_than_equal_to[1]',
            'min_lift'       => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/analisis')->withInput()->with('error', 'Input tidak valid. Support, Confidence, dan Lift harus angka desimal positif (contoh: 0.1).');
        }

        $minSupport = $this->request->getPost('min_support');
        $minConfidence = $this->request->getPost('min_confidence');
        $minLift = $this->request->getPost('min_lift');

        // Simpan parameter ini untuk ditampilkan di view
        $lastParams = [
            'support'    => $minSupport,
            'confidence' => $minConfidence,
            'lift'       => $minLift
        ];

        // 2. Tentukan Path ke Python
        $pythonPath = 'python'; // Ubah ini jika 'python' saja tidak dikenal
        $scriptPath = WRITEPATH . 'python/proses_apriori.py';

        // 3. Bangun Perintah Command Line
        $command = escapeshellcmd(
            $pythonPath . ' ' . $scriptPath . ' ' . 
            escapeshellarg($minSupport) . ' ' . 
            escapeshellarg($minConfidence) . ' ' .
            escapeshellarg($minLift)
        );

        // 4. Jalankan Skrip Python
        exec($command, $output, $returnCode);

        // 5. Tangani Hasil dari Python
        if ($returnCode !== 0) {
            // Jika skrip Python-nya sendiri error (bukan error logic)
            return redirect()->to('/analisis')->withInput()->with('error', 'Gagal menjalankan skrip Python. Kode: ' . $returnCode . ' | Output: ' . implode(' ', $output));
        }

        // Output (baris terakhir) adalah JSON yang kita cetak di Python
        $resultJson = $output[count($output) - 1] ?? '{}';
        $result = json_decode($resultJson, true);

        // [PERBAIKAN] Kesalahan ketik 'E_NOTICE' telah dihapus
        if (json_last_error() !== JSON_ERROR_NONE || !isset($result['status'])) {
             return redirect()->to('/analisis')->withInput()->with('error', 'Gagal membaca respon dari Python. Respon: ' . $resultJson);
        }

        // 6. Set Flashdata berdasarkan respon JSON dari Python
        if ($result['status'] === 'success') {
            // Kirim parameter ke sesi flashdata
            session()->setFlashdata('last_params', $lastParams); 
            return redirect()->to('/analisis')->with('success', $result['message']);
        } elseif ($result['status'] === 'info') {
             return redirect()->to('/analisis')->with('info', $result['message']);
        } else {
            return redirect()->to('/analisis')->withInput()->with('error', $result['message']);
        }
    }
}
