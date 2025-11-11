<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DatasetSparepartModel;
// TIDAK PERLU PhpSpreadsheet lagi

/**
 * Controller untuk mengelola dataset sparepart (16 kolom biner)
 * Diubah untuk import CSV
 */
class Dataset extends BaseController
{
    protected $datasetModel;
    protected $sparepartFields;

    public function __construct()
    {
        // Inisialisasi Model
        $this->datasetModel = new DatasetSparepartModel();

        // Definisikan 16 nama kolom sparepart
        $this->sparepartFields = [
            'busi', 'koil', 'cdi', 'soket_pengapian',
            'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
            'kampas_kopling', 'gear_set', 'bearing',
            'aki', 'bohlam',
            'oli', 'filter_udara', 'filter_oli'
        ];
    }

    /**
     * Menampilkan halaman utama dataset dengan semua data.
     */
    public function index()
    {
        $data = [
            'title'       => 'Manajemen Dataset Sparepart',
            'dataset'     => $this->datasetModel->findAll(), // Ambil semua data
            'active_menu' => 'dataset',
            'field_names' => $this->sparepartFields // Kirim nama fields ke view
        ];

        return view('dataset/index', $data); // Target: app/Views/dataset/index.php
    }

    /**
     * Menyimpan data baru ATAU mengupdate data lama dari form manual.
     */
    public function save()
    {
        $id = $this->request->getPost('id'); // Ambil ID (jika ada, berarti update)

        // 1. Validasi Input
        $rules = [
            'tanggal' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal
            return redirect()->to('/dataset')->withInput()->with('error', 'Validasi gagal, format tanggal salah.');
        }

        // 2. Siapkan data untuk disimpan
        $dataToSave = [
            'tanggal' => $this->request->getPost('tanggal'),
        ];

        // 3. Looping 16 sparepart fields
        foreach ($this->sparepartFields as $field) {
            $dataToSave[$field] = $this->request->getPost($field) ? 1 : 0;
        }

        // 4. Simpan atau Update
        try {
            if ($id) {
                // Update data
                $this->datasetModel->update($id, $dataToSave);
                $message = 'Data berhasil diupdate!';
            } else {
                // Simpan data baru
                $this->datasetModel->save($dataToSave);
                $message = 'Data berhasil ditambahkan!';
            }
            return redirect()->to('/dataset')->with('success', $message);
        } catch (\Exception $e) {
            log_message('error', 'Error save dataset: ' . $e->getMessage());
            return redirect()->to('/dataset')->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * [DIPERBAIKI] Memproses file CSV (.csv) yang di-upload.
     * Mengganti preg_replace yang error dengan str_replace yang lebih aman
     */
    public function upload()
    {
        $file = $this->request->getFile('dataset_csv');

        // 1. Validasi File
        $allowedMimes = [
            'text/csv',
            'application/csv',
            'text/plain', // Fallback untuk beberapa sistem
        ];

        if ($file === null || !$file->isValid() || !in_array($file->getMimeType(), $allowedMimes)) {
            return redirect()->to('/dataset')->with('error', 'Upload gagal. Pastikan Anda memilih file .csv (CSV) yang valid.');
        }

        try {
            $filePath = $file->getRealPath();
            $fileHandle = fopen($filePath, 'r');

            if ($fileHandle === false) {
                throw new \Exception('Gagal membuka file CSV.');
            }

            // 2. Baca Header
            $rawHeader = fgetcsv($fileHandle, 2048, ';'); // Tetap pakai ';'
            if ($rawHeader === false) {
                throw new \Exception('File CSV kosong atau format header salah.');
            }
            
            // Sanitasi header (e.g., "Filter Udara" -> "filter_udara")
            $header = [];
            foreach ($rawHeader as $h) {
                $header[] = strtolower(str_replace(' ', '_', trim($h)));
            }

            // [PERBAIKAN BUG PREG_REPLACE]
            // Ganti regex yang rumit dengan str_replace sederhana untuk 3 byte BOM (ï»¿)
            if (isset($header[0])) {
                $bom = "\xEF\xBB\xBF";
                $header[0] = str_replace($bom, '', $header[0]);
            }

            // Validasi header
            if (!isset($header[0]) || $header[0] !== 'tanggal' || !in_array('busi', $header) || !in_array('filter_oli', $header)) {
                fclose($fileHandle);
                log_message('error', 'Header CSV Ditolak. Header[0]: ' . ($header[0] ?? 'N/A'));
                return redirect()->to('/dataset')->with('error', 'Format header file CSV tidak sesuai. Pastikan kolom pertama adalah "tanggal" dan 16 kolom sparepart ada.');
            }

            // 3. Loop data (mulai dari baris ke-2)
            $dataToInsert = [];
            $rowCount = 0;
            $line = 2; // Mulai hitung baris data dari 2

            // [TETAP PAKAI ';']
            while (($row = fgetcsv($fileHandle, 2048, ';')) !== false) {
                if (count($row) !== count($header)) {
                    // Lewati baris jika jumlah kolom tidak cocok
                    log_message('warning', "CSV Upload: Baris {$line} dilewati. Jumlah kolom: " . count($row) . " (Harusnya: " . count($header) . ")");
                    continue;
                }

                $rowData = [];
                foreach ($header as $index => $colName) {
                    if (!isset($row[$index])) continue;
                    $value = trim($row[$index]);

                    if ($colName == 'tanggal') {
                        // Validasi format tanggal (coba Y-m-d, d-m-Y, dan d/m/Y)
                        $dateObj = \DateTime::createFromFormat('Y-m-d', $value);
                        if ($dateObj === false || $dateObj->format('Y-m-d') !== $value) {
                             // Coba format d-m-Y
                             $dateObj = \DateTime::createFromFormat('d-m-Y', $value);
                             if ($dateObj === false) {
                                // Coba format d/m/Y
                                $dateObj = \DateTime::createFromFormat('d/m/Y', $value);
                             }
                             if ($dateObj === false) {
                                // Jika semua gagal, lempar error
                                throw new \Exception("Format tanggal salah di baris {$line}. Harap gunakan format YYYY-MM-DD, DD-MM-YYYY, atau DD/MM/YYYY. Ditemukan: '{$value}'");
                             }
                             $rowData['tanggal'] = $dateObj->format('Y-m-d'); // Ubah ke format DB
                        } else {
                            $rowData['tanggal'] = $value; // Sudah Y-m-d
                        }

                    } elseif (in_array($colName, $this->sparepartFields)) {
                        // Ambil nilai 0 atau 1
                        $rowData[$colName] = (int) $value;
                    }
                }
                
                if (!empty($rowData['tanggal'])) {
                    $dataToInsert[] = $rowData;
                    $rowCount++;
                }
                $line++;
            }
            fclose($fileHandle);

            // 4. Simpan ke Database (Hapus dulu data lama)
            if (!empty($dataToInsert)) {
                $this->datasetModel->emptyTable(); // TRUNCATE
                $this->datasetModel->insertBatch($dataToInsert); // Insert data baru
            }

            return redirect()->to('/dataset')->with('success', "Upload CSV selesai! {$rowCount} baris data berhasil diimpor.");

        } catch (\Exception $e) {
            log_message('error', 'Error upload csv: ' . $e->getMessage());
            return redirect()->to('/dataset')->with('error', 'Terjadi error saat membaca file CSV: ' . $e->getMessage());
        }
    }


    /**
     * Menghapus semua data dari tabel dataset.
     */
    public function hapusSemua()
    {
        try {
            $countBefore = $this->datasetModel->countAllResults();
            if ($countBefore == 0) {
                return redirect()->to('/dataset')->with('info', 'Tidak ada data untuk dihapus.');
            }

            $this->datasetModel->emptyTable(); // TRUNCATE
            return redirect()->to('/dataset')->with('success', "Semua data ({$countBefore} baris) berhasil dihapus.");
        
        } catch (\Exception $e) {
            log_message('error', 'Error hapusSemua: ' . $e->getMessage());
            return redirect()->to('/dataset')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus satu baris data berdasarkan ID.
     */
    public function delete($id = null)
    {
        if (!is_numeric($id) || $id === null) {
            return redirect()->to('/dataset')->with('error', 'ID data tidak valid.');
        }

        $data = $this->datasetModel->find($id);
        if ($data) {
            $this->datasetModel->delete($id);
            return redirect()->to('/dataset')->with('success', 'Data berhasil dihapus.');
        }
        return redirect()->to('/dataset')->with('error', 'Data tidak ditemukan.');
    }
}
