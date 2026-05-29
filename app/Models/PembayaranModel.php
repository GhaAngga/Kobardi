<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table      = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $allowedFields = [
        'id_pembayaran',
        'id_tagihan',
        'id_tenant',
        'metode',
        'bank_ewallet',
        'bukti',
        'tgl_kedatangan',
        'jam_kedatangan',
        'tgl_pembayaran'
    ];

    // Kalau id_pembayaran AUTO_INCREMENT:
    protected $useAutoIncrement = true;

    // Kalau mau otomatis isi created_at (opsional)
    protected $useTimestamps = false;
}
