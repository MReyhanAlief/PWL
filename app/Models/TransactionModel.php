<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transaction';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'username', 
        'total_harga', 
        'alamat', 
        'ongkir', 
        'status',
        'biaya_jasa',       // DOUBLE NULL -> Nilai biaya jasa (1% atau 2%)
        'voucher_code',     // VARCHAR(20) NULL -> Kode voucher yang digunakan
        'diskon_voucher',   // DOUBLE NULL -> Nilai diskon dari voucher
        'free_mouse',       // DOUBLE NULL -> Nilai free mouse (Rp 150.000 jika eligible)
        'subtotal'          // Komponen subtotal setelah kalkulasi potongan promo
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = true;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}