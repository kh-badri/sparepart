<?php

namespace App\Models;

use CodeIgniter\Model;

class AturanAprioriModel extends Model
{
    protected $table = 'aturan_apriori';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'antecedents',
        'consequents',
        'support',
        'confidence',
        'lift',
        'created_at'
    ];
    public function getDistinctAntecedents()
{
    return $this->distinct()
                ->select('antecedents')
                ->orderBy('antecedents', 'ASC')
                ->findAll();
}
    
}
