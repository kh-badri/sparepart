<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DatasetSparepartModel;

/**
 * Controller untuk mengelola dataset sparepart (REVISI: 11 Gejala + 16 Sparepart)
 */
class Dataset extends BaseController
{
    protected $datasetModel;
    protected $sparepartFields;
    protected $gejalaFields; // [REVISI] Kolom baru untuk gejala
    protected $allFields;      // [REVISI] Gabungan gejala + sparepart

    public function __construct()
    {
        // Inisialisasi Model
        $this->datasetModel = new DatasetSparepartModel();

        // [REVISI] Definisikan 11 nama kolom gejala (WAJIB lowercase & snake_case)
        $this->gejalaFields = [
            'mesin_susah_menyala', 'pengapian_bermasalah', 'rem_blong_tidak_berfungsi',
            'rem_berdecit', 'rem_tidak_pakem', 'kopling_selip', 'transmisi_berisik',
            'roda_goyang', 'starter_mati', 'lampu_mati', 'servis_rutin'
        ];

        // Definisikan 16 nama kolom sparepart (sudah benar)
        $this->sparepartFields = [
            'busi', 'koil', 'cdi', 'soket_pengapian',
            'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
            'kampas_kopling', 'gear_set', 'bearing',
            'aki', 'bohlam',
            'oli', 'filter_udara', 'filter_oli'
        ];

        // [REVISI] Gabungkan kedua array untuk validasi
        $this->allFields = array_merge($this->gejalaFields, $this->sparepartFields);
    }

    // --------------------------------------------------------------------
    // [REVISI] FUNGSI MIGRASI DATABASE (Jalankan 1x)
    // --------------------------------------------------------------------
    public function tambahKolomGejala()
    {
        $db = \Config\Database::connect();
        $tableName = $this->datasetModel->getTable(); // Ambil nama tabel dari model
        $sukses = [];
        $gagal = [];

        foreach ($this->gejalaFields as $field) {
            // Cek dulu apakah kolom sudah ada
            if (!$db->fieldExists($field, $tableName)) {
                // Perintah SQL untuk menambah kolom
                $sql = "ALTER TABLE `{$tableName}` ADD `{$field}` INT(1) DEFAULT 0";
                
                try {
                    $db->query($sql);
                    $sukses[] = $field;
                } catch (\Exception $e) {
                    $gagal[] = "{$field}: " . $e->getMessage();
                }
            } else {
                $gagal[] = "{$field} (sudah ada)";
            }
        }

        $message = "Migrasi Selesai. <br>Kolom sukses ditambah: " . implode(', ', $sukses) .
                   "<br>Kolom gagal/sudah ada: " . implode(', ', $gagal);

        return redirect()->to('/dataset')->with('info', $message);
    }


    /**
     * Menampilkan halaman utama dataset dengan semua data.
     */
    public function index()
    {
        $data = [
            'title'       => 'Manajemen Dataset', // [REVISI] Judul
            'dataset'     => $this->datasetModel->findAll(),
            'active_menu' => 'dataset',
            'gejala_fields' => $this->gejalaFields, // [REVISI] Kirim gejala ke view
            'sparepart_fields' => $this->sparepartFields, // [REVISI] Ubah nama var
            'field_names' => $this->allFields // [REVISI] Kirim semua fields (mungkin tidak terpakai)
        ];

        return view('dataset/index', $data); 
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

        // [REVISI] 3. Looping 11 gejala fields
        foreach ($this->gejalaFields as $field) {
            $dataToSave[$field] = $this->request->getPost($field) ? 1 : 0;
        }

        // [REVISI] 4. Looping 16 sparepart fields
        foreach ($this->sparepartFields as $field) {
            $dataToSave[$field] = $this->request->getPost($field) ? 1 : 0;
        }

        // 5. Simpan atau Update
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
     * [REVISI] Memproses file CSV (.csv) yang di-upload.
     * Disesuaikan untuk format 11 Gejala + 16 Sparepart.
     */
    public function upload()
    {
        $file = $this->request->getFile('dataset_csv');

        // 1. Validasi File
        $allowedMimes = [
            'text/csv',
            'application/csv',
            'text/plain', // Fallback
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
            $rawHeader = fgetcsv($fileHandle, 4096, ';'); // [REVISI] Naikkan buffer
            if ($rawHeader === false) {
                throw new \Exception('File CSV kosong atau format header salah.');
            }
            
            // Sanitasi header
            $header = [];
            foreach ($rawHeader as $h) {
                $header[] = strtolower(str_replace(' ', '_', trim($h)));
            }

            // [PERBAIKAN BUG PREG_REPLACE]
            if (isset($header[0])) {
                $bom = "\xEF\xBB\xBF";
                $header[0] = str_replace($bom, '', $header[0]);
            }

            // [REVISI] Validasi header baru
            if (!isset($header[0]) || $header[0] !== 'tanggal' || !in_array('mesin_susah_menyala', $header) || !in_array('busi', $header)) {
                fclose($fileHandle);
                log_message('error', 'Header CSV Ditolak. Header[0]: ' . ($header[0] ?? 'N/A') . '. Headers: ' . implode(',', $header));
                return redirect()->to('/dataset')->with('error', 'Format header file CSV tidak sesuai. Pastikan kolom pertama "tanggal", dan kolom gejala (cth: mesin_susah_menyala) serta sparepart (cth: busi) ada.');
            }

            // 3. Loop data (mulai dari baris ke-2)
            $dataToInsert = [];
            $rowCount = 0;
            $line = 2; // Mulai hitung baris data dari 2

            while (($row = fgetcsv($fileHandle, 4096, ';')) !== false) { // [REVISI] Naikkan buffer
                if (count($row) !== count($header)) {
                    log_message('warning', "CSV Upload: Baris {$line} dilewati. Jumlah kolom: " . count($row) . " (Harusnya: " . count($header) . ")");
                    continue;
                }

                $rowData = [];
                foreach ($header as $index => $colName) {
                    if (!isset($row[$index])) continue;
                    $value = trim($row[$index]);

                    if ($colName == 'tanggal') {
                        // Validasi format tanggal (coba Y-m-d, d-m-Y, dan d/m/Y)
                        $dateObj = \DateTime::createFromFormat('Y-m-d', $value); // Format dari Python
                        if ($dateObj === false || $dateObj->format('Y-m-d') !== $value) {
                             // Coba format d-m-Y
                            $dateObj = \DateTime::createFromFormat('d-m-Y', $value);
                            if ($dateObj === false) {
                                // Coba format d/m-Y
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
                    
                    // ==========================================================
                    // [PERBAIKAN BUG] Kurung kurawal '}' ditambahkan di sini
                    // Ini memisahkan 'if (tanggal)' dari 'elseif (gejala/sparepart)'
                    // ==========================================================
                    } elseif (in_array($colName, $this->allFields)) {
                        // Ambil nilai 0 atau 1
                        $rowData[$colName] = (int) $value;
                    }
                } // Selesai loop foreach header
                
                if (!empty($rowData['tanggal'])) {
                    $dataToInsert[] = $rowData;
                    $rowCount++;
                }
                $line++;
            } // Selesai loop while baris
            fclose($fileHandle);

            // 4. [PERBAIKAN SESUAI PERMINTAAN ANDA]
            // Baris $this->datasetModel->emptyTable(); DIBUANG/DI-KOMENTARI.
            // Ini akan membuat data BARU ditambahkan (append) ke data LAMA.
            if (!empty($dataToInsert)) {
                // $this->datasetModel->emptyTable(); // TRUNCATE (JANGAN JALANKAN INI)
                $this->datasetModel->insertBatch($dataToInsert); // Langsung insert data baru
            }

            // [PERBAIKAN] Ubah pesan sukses agar lebih jelas
            return redirect()->to('/dataset')->with('success', "Upload CSV selesai! {$rowCount} baris data baru berhasil DITAMBAHKAN.");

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