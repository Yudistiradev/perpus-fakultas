<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id_buku'; // Pastiin ini id_buku
    protected $useAutoIncrement = true;
    
    // DAFTAR KOLOM YANG BOLEH DIISI (Harus sama persis kayak di Database)
    protected $allowedFields    = [
        'judul', 
        'pengarang', 
        'penerbit', 
        'tahun_terbit', // <--- INI BIANG KEROKNYA, DI DB HARUS ADA
        'stok', 
        'id_kategori', 
        'sampul'
    ];
}