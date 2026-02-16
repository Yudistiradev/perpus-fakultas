<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class PeminjamanController extends BaseController
{
    // 1. FITUR MAHASISWA PINJAM BUKU (Aksi dari Modal)
    public function proses_pinjam($id_buku)
    {
        $session = session();
        $id_user = $session->get('id_user');

        // Kalau belum login, tendang ke login
        if (!$id_user) {
            return redirect()->to('/')->with('error', 'Silakan login dulu!');
        }

        $bukuModel = new BukuModel();
        $pinjamModel = new PeminjamanModel();

        // Ambil Data Inputan dari Form Modal
        $nim = $this->request->getPost('nim');
        
        // --- BAGIAN INI YANG GUE PERBAIKI (PENGAMAN DURASI) ---
        $lama_input = $this->request->getPost('lama_pinjam');
        // Kalau kosong, paksa jadi 7. Kalau ada isinya, ambil angkanya.
        $lama = $lama_input ? (int)$lama_input : 7; 
        // ------------------------------------------------------

        // Cek Stok Buku
        $buku = $bukuModel->find($id_buku);
        if (!$buku || $buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Yah, stok buku ini habis!');
        }

        // Hitung Tanggal Pinjam & Kembali
        $tgl_pinjam = date('Y-m-d');
        // Sekarang pasti aman karena $lama minimal bernilai 7
        $tgl_kembali = date('Y-m-d', strtotime("+$lama days"));

        // Simpan ke Database
        $pinjamModel->save([
            'id_user'     => $id_user,
            'id_buku'     => $id_buku,
            'tgl_pinjam'  => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali,
            'status'      => 'dipinjam',
            'denda'       => 0,
            'keterangan'  => 'NIM: ' . $nim . ' (' . $lama . ' Hari)'
        ]);

        // Kurangi Stok Buku (-1)
        $bukuModel->update($id_buku, ['stok' => $buku['stok'] - 1]);

        return redirect()->to('/home')->with('msg', 'Berhasil pinjam buku! Jangan telat balikin ya.');
    }

    // 2. FITUR MAHASISWA LIHAT RIWAYAT
    public function riwayat()
    {
        $id_user = session()->get('id_user');
        $pinjamModel = new \App\Models\PeminjamanModel(); 

        // Ambil data Pinjam + Judul Buku + Sampul
        $data['riwayat'] = $pinjamModel->select('peminjaman.*, buku.judul, buku.sampul')
            ->join('buku', 'buku.id_buku = peminjaman.id_buku')
            ->where('peminjaman.id_user', $id_user)
            ->orderBy('id_pinjam', 'DESC')
            ->findAll();

        return view('riwayat_pinjam', $data);
    }

    // 3. FITUR ADMIN LIHAT DATA PINJAM
    public function daftar_peminjaman()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul, users.username');
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $builder->join('users', 'users.id_user = peminjaman.id_user');
        $builder->orderBy('id_pinjam', 'DESC');
        
        $data['peminjaman'] = $builder->get()->getResultArray();

        return view('admin/data_peminjaman', $data);
    }

    // 4. FITUR ADMIN TERIMA PENGEMBALIAN (Ada Denda)
    public function selesai($id_pinjam)
    {
        $pinjamModel = new PeminjamanModel();
        $bukuModel = new BukuModel();

        $transaksi = $pinjamModel->find($id_pinjam);
        
        // Logika Denda
        $tgl_wajib = strtotime($transaksi['tgl_kembali']);
        $tgl_now = time();
        $denda = 0;
        $ket = "Tepat Waktu";

        if($tgl_now > $tgl_wajib){
            $selisih = floor(($tgl_now - $tgl_wajib)/(60*60*24));
            $denda = $selisih * 1000; // Denda 1000/hari
            $ket = "Telat " . $selisih . " Hari"; 
        }

        // Update Peminjaman
        $pinjamModel->update($id_pinjam, [
            'status' => 'dikembalikan',
            'denda' => $denda,
            'keterangan' => $ket
        ]);

        // Balikin Stok Buku
        $buku = $bukuModel->find($transaksi['id_buku']);
        $bukuModel->update($transaksi['id_buku'], ['stok' => $buku['stok'] + 1]);

        return redirect()->to('/admin/peminjaman')->with('msg', 'Buku kembali. ' . $ket);
    }

    // 5. FITUR ADMIN LAPOR HILANG
    public function hilang($id_pinjam)
    {
        $pinjamModel = new PeminjamanModel();
        $pinjamModel->update($id_pinjam, [
            'status' => 'hilang',
            'denda' => 50000,
            'keterangan' => 'Hilang (Ganti Rugi)'
        ]);
        return redirect()->to('/admin/peminjaman')->with('msg', 'Dicatat hilang. Denda 50rb.');
    }
} 