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

    // [REVISI] Ini adalah 28 kolom yang Boleh diisi
    // (1 Tanggal + 11 Gejala + 16 Sparepart)
    protected $allowedFields    = [
        'tanggal',
        
        // 11 Kolom Gejala
        'mesin_susah_menyala',
        'pengapian_bermasalah',
        'rem_blong_tidak_berfungsi',
        'rem_berdecit',
        'rem_tidak_pakem',
        'kopling_selip',
        'transmisi_berisik',
        'roda_goyang',
        'starter_mati',
        'lampu_mati',
        'servis_rutin',

        // 16 Kolom Sparepart
        'busi', 'koil', 'cdi', 'soket_pengapian',
        'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
        'kampas_kopling', 'gear_set', 'bearing',
        'aki', 'bohlam',
        'oli', 'filter_udara', 'filter_oli'
    ];

    // Dates
    protected $useTimestamps = false; // Kita tidak pakai created_at/updated_at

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
     * [REVISI] Mengambil daftar 16 nama spare part saja.
     * untuk digunakan di dropdown form rekomendasi.
     */
    public function getSparepartNames()
    {
        // Definisikan 16 nama kolom sparepart secara eksplisit
        $sparepartFields = [
            'busi', 'koil', 'cdi', 'soket_pengapian',
            'kampas_rem', 'minyak_rem', 'piringan_cakram', 'kabel_rem',
            'kampas_kopling', 'gear_set', 'bearing',
            'aki', 'bohlam',
            'oli', 'filter_udara', 'filter_oli'
        ];

        // Urutkan berdasarkan abjad agar rapi di dropdown
        sort($sparepartFields);

        // Kembalikan array nama-nama spare part
        return $sparepartFields;
    }

    /**
     * [BARU] Mengambil daftar 11 nama gejala saja.
     * Ini akan SANGAT BERGUNA untuk form Analisis/Rekomendasi Anda nanti.
     */
    public function getGejalaNames()
    {
        // Definisikan 11 nama kolom gejala secara eksplisit
        $gejalaFields = [
            'mesin_susah_menyala', 'pengapian_bermasalah', 'rem_blong_tidak_berfungsi',
            'rem_berdecit', 'rem_tidak_pakem', 'kopling_selip', 'transmisi_berisik',
            'roda_goyang', 'starter_mati', 'lampu_mati', 'servis_rutin'
        ];

        // Urutkan berdasarkan abjad
        sort($gejalaFields);

        // Kembalikan array nama-nama gejala
        return $gejalaFields;
    }
}