<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AturanAprioriModel;
use App\Models\DatasetSparepartModel; // [REVISI] Kita butuh model ini
use App\Models\HistoryRekomendasiModel;

class Rekomendasi extends BaseController
{
    protected $aturanModel;
    protected $sparepartModel; // [REVISI] Ganti nama agar jelas
    protected $historyModel;

    public function __construct()
    {
        $this->aturanModel = new AturanAprioriModel();
        // [REVISI] Kita panggil DatasetSparepartModel
        $this->sparepartModel = new DatasetSparepartModel(); 
        $this->historyModel = new HistoryRekomendasiModel();
    }

    /**
     * Helper function internal untuk membersihkan string 'consequents'
     * (Tidak ada perubahan, fungsi ini sudah benar)
     */
    private function cleanConsequentString($str)
    {
        if ($str === null) {
            return null;
        }
        // Membersihkan 'frozenset', kurung, dan tanda kutip
        // Ini akan mengubah "frozenset({'oli', 'filter_udara'})" menjadi "oli,filter_udara"
        $str = str_replace(["frozenset({", "})", "'", " "], "", $str);
        return $str;
    }

    public function index()
    {
        $data = [
            'title'       => 'Rekomendasi Spare Part',
            'active_menu' => 'rekomendasi',
            
            // [REVISI UTAMA 1]
            // Ambil daftar Gejala (antecedents) unik dari tabel aturan
            // Ini jauh lebih baik daripada memanggil model dataset
            'gejala_list' => $this->aturanModel->getDistinctAntecedents(),
            
            'hasil_rekomendasi' => [],
            'gejala_terpilih' => null // [REVISI] Ganti nama variabel
        ];

        // [REVISI UTAMA 2]
        // Ganti nama 'sparepart_input' menjadi 'gejala_input'
        // Ini harus SAMA dengan atribut 'name' di form dropdown Anda
        $gejalaTerpilih = $this->request->getPost('gejala_input');

        if ($gejalaTerpilih) { // Jika gejala dipilih dari form
            
            // [REVISI UTAMA 3]
            // Logika pencarian:
            // Cari aturan dimana 'antecedents' adalah gejala yang dipilih
            $hasil = $this->aturanModel
                ->where('antecedents', $gejalaTerpilih) 
                ->orderBy('confidence', 'DESC')
                ->findAll();

            $data['hasil_rekomendasi'] = $hasil;
            $data['gejala_terpilih'] = $gejalaTerpilih;
        }

        // Anda perlu mengupdate view 'rekomendasi/index.php'
        return view('rekomendasi/index', $data);
    }

    /**
     * Menerima data dari tombol 'Simpan ke History'
     */
    public function save_to_history()
    {
        // [REVISI] Sesuaikan nama variabel agar konsisten
        $gejala_dicari = $this->request->getPost('gejala_dicari');
        $rekomendasi_kotor = $this->request->getPost('rekomendasi_diberikan');

        $data = [
            // [REVISI] Ganti nama kolom (Asumsi tabel history Anda)
            'sparepart_dicari'    => $gejala_dicari, 
            'rekomendasi_diberikan' => $this->cleanConsequentString($rekomendasi_kotor),
            'confidence'          => $this->request->getPost('confidence'),
            'lift'                => $this->request->getPost('lift'),
        ];

        try {
            $this->historyModel->save($data);
            session()->setFlashdata('success', 'Rekomendasi berhasil disimpan ke history.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menyimpan history: ' . $e->getMessage());
        }

        return redirect()->to('/history');
    }
}