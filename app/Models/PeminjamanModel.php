<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model 
{
    protected $table      = 'peminjaman';
    protected $primaryKey = 'id_pinjam';
    protected $useAutoIncrement = true;

    // 👇 INI KUNCINYA! 'denda' & 'keterangan' WAJIB DIMASUKIN SINI
    protected $allowedFields = [
        'id_user', 
        'id_buku', 
        'nim',          // Tambahin nim juga biar kecatat
        'tgl_pinjam', 
        'tgl_kembali', 
        'status', 
        'denda',        // <--- INI BIAR DENDA BISA DISIMPAN
        'keterangan'    // <--- INI BIAR ALASANNYA MUNCUL
    ];
}