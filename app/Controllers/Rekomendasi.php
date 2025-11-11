<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AturanAprioriModel;
use App\Models\DatasetSparepartModel;
use App\Models\HistoryRekomendasiModel;

class Rekomendasi extends BaseController
{
    protected $aturanModel;
    protected $sparepartModel;
    protected $historyModel;

    public function __construct()
    {
        $this->aturanModel = new AturanAprioriModel();
        $this->sparepartModel = new DatasetSparepartModel();
        $this->historyModel = new HistoryRekomendasiModel();
    }

    /**
     * Helper function internal untuk membersihkan string 'consequents'
     */
    private function cleanConsequentString($str)
    {
        if ($str === null) {
            return null;
        }
        return str_replace(["frozenset({", "})", "'", " "], "", $str);
    }

    public function index()
    {
        $data = [
            'title'         => 'Rekomendasi Spare Part',
            'active_menu'   => 'rekomendasi',
            'sparepart_list' => $this->sparepartModel->getSparepartNames(),
            'hasil_rekomendasi' => [],
            'sparepart_terpilih' => null
        ];

        // [PERBAIKAN UTAMA DI SINI]
        // Kita tidak lagi mengecek "post", tapi kita cek:
        // "Apakah ada data 'sparepart_input' yang dikirim?"
        $itemTerpilih = $this->request->getPost('sparepart_input');

        if ($itemTerpilih) { // Jika $itemTerpilih ada isinya (tidak null)
            
            // ========================================================
            // TES DEBUG BARU: 
            // Sekarang 'dd()' ini PASTI akan jalan.
            // Hapus baris ini setelah tes berhasil.
           
            // ========================================================


            // Logika pencarian kita (yang dari sebelumnya, sudah benar)
            $hasil = $this->aturanModel
                ->where('antecedents', $itemTerpilih) // Langsung cari 'aki'
                ->orderBy('confidence', 'DESC')
                ->findAll();

//                 $queryTerakhir = $this->aturanModel->db->getLastQuery();
//         dd($hasil, (string) $queryTerakhir);

            $data['hasil_rekomendasi'] = $hasil;
            $data['sparepart_terpilih'] = $itemTerpilih;
        }

        return view('rekomendasi/index', $data);
    }

    /**
     * Menerima data dari tombol 'Simpan ke History'
     */
    public function save_to_history()
    {
        $dicari = $this->request->getPost('sparepart_dicari');
        $rekomendasi_kotor = $this->request->getPost('rekomendasi_diberikan');

        $data = [
            'sparepart_dicari'      => $dicari, // Ini sudah bersih
            'rekomendasi_diberikan' => $this->cleanConsequentString($rekomendasi_kotor),
            'confidence'            => $this->request->getPost('confidence'),
            'lift'                  => $this->request->getPost('lift'),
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