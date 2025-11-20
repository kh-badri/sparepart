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
        // --- PERBAIKAN UTAMA DI SINI ---
        
        // 1. Ambil Input atau Gunakan Nilai Default
        // Karena input fields dihilangkan/disembunyikan, kita bisa memberi nilai default 
        // yang sudah ditetapkan (0.05, 0.5, 1.0) sebagai fallback.
        
        // Nilai Default yang ditetapkan (sesuai hidden input di View)
        $defaultSupport = 0.05;
        $defaultConfidence = 0.5;
        $defaultLift = 1.0;

        // Ambil nilai dari POST (yang berasal dari hidden input), jika gagal, gunakan default
        $minSupport = (float)($this->request->getPost('min_support') ?? $defaultSupport);
        $minConfidence = (float)($this->request->getPost('min_confidence') ?? $defaultConfidence);
        $minLift = (float)($this->request->getPost('min_lift') ?? $defaultLift);
        
        // Catatan: Karena input sudah diset secara hidden dengan nilai valid, 
        // kita bisa MENGHILANGKAN VALIDASI FORM formal untuk menyederhanakan kode.
        // Jika Anda ingin tetap menjaga validasi dasar:
        if ($minSupport <= 0 || $minSupport > 1 || $minConfidence <= 0 || $minConfidence > 1 || $minLift <= 0) {
             return redirect()->to('/analisis')->with('error', 'Terjadi kesalahan parameter. Silakan coba lagi.');
        }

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
        // Pastikan Anda menggunakan $minSupport, $minConfidence, $minLift yang sudah terisi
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
            // Hati-hati: output bisa sangat panjang jika ada error Python!
            return redirect()->to('/analisis')->with('error', 'Gagal menjalankan skrip Python. Kode: ' . $returnCode . ' | Output: ' . implode(' ', array_slice($output, -5)));
        }

        // Output (baris terakhir) adalah JSON yang kita cetak di Python
        $resultJson = $output[count($output) - 1] ?? '{}';
        $result = json_decode($resultJson, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($result['status'])) {
            return redirect()->to('/analisis')->with('error', 'Gagal membaca respon dari Python. Respon: ' . $resultJson);
        }

        // 6. Set Flashdata berdasarkan respon JSON dari Python
        if ($result['status'] === 'success') {
            // Kirim parameter ke sesi flashdata
            session()->setFlashdata('last_params', $lastParams); 
            return redirect()->to('/analisis')->with('success', $result['message']);
        } elseif ($result['status'] === 'info') {
            return redirect()->to('/analisis')->with('info', $result['message']);
        } else {
            // Jika statusnya 'error' dari Python (bukan error eksekusi)
            return redirect()->to('/analisis')->with('error', $result['message']);
        }
    }
}