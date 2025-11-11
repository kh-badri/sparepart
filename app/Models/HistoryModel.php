<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryModel extends Model
{
    protected $table            = 'history_rekomendasi';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'sparepart_dicari', 'rekomendasi_diberikan', 'confidence', 'lift'
    ];

    // Menggunakan created_at
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}