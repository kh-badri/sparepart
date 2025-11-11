<?php

namespace App\Models;

use CodeIgniter\Model;

class DatasetSparepartModel extends Model
{
    protected $table            = 'dataset_sparepart'; // Nama tabel di database Anda
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // Ini adalah 17 kolom yang Boleh diisi (1 Tanggal + 16 Sparepart)
    // Pastikan nama ini SAMA PERSIS dengan kolom di tabel database Anda
    protected $allowedFields    = [
        'tanggal',
        'busi', 'koil', 'cdi', 'soket_pengapian',
        'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
        'kampas_kopling', 'gear_set', 'bearing',
        'aki', 'bohlam',
        'oli', 'filter_udara', 'filter_oli'
    ];

    // Dates
    protected $useTimestamps = false; // Kita tidak pakai created_at/updated_at untuk data ini

    /**
     * Fungsi helper untuk TRUNCATE (mengosongkan) tabel
     * Ini jauh lebih cepat daripada delete baris per baris
     */
    public function emptyTable()
    {
        // TRUNCATE TABLE akan me-reset auto_increment ID
        return $this->db->table($this->table)->truncate();
    }
    /**
     * Mengambil daftar nama spare part dari $allowedFields
     * untuk digunakan di dropdown form rekomendasi.
     */
    public function getSparepartNames()
    {
        // Ambil semua field yang diizinkan
        $fields = $this->allowedFields;

        // Hapus 'tanggal' dari daftar, karena itu bukan item
        if (($key = array_search('tanggal', $fields)) !== false) {
            unset($fields[$key]);
        }

        // Urutkan berdasarkan abjad agar rapi di dropdown
        sort($fields);

        // Kembalikan array nama-nama spare part
        // (Contoh: ['aki', 'bearing', 'bohlam', 'busi', ...])
        return $fields;
    }
}