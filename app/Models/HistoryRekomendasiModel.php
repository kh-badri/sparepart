<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryRekomendasiModel extends Model
{
    protected $table            = 'history_rekomendasi'; // Nama tabel Anda
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Sesuaikan field ini dengan nama kolom di tabel Anda
    protected $allowedFields    = [
        'sparepart_dicari',
        'rekomendasi_diberikan',
        'confidence',
        'lift',
        // 'created_at' (Jika Anda menggunakan timestamps)
    ];

    // Dates
    protected $useTimestamps = true; // Set true jika tabel Anda punya created_at/updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}