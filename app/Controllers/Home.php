<?php

namespace App\Controllers;
use App\Models\BukuModel;

class Home extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();

        // 1. Ambil input
        $jurusan = $this->request->getVar('jurusan') ?? ''; 
        $keyword = $this->request->getVar('keyword') ?? '';

        // 2. Filter
        if ($jurusan !== '') {
            $bukuModel->where('id_kategori', $jurusan);
        }
        if ($keyword !== "") {
            $bukuModel->like('judul', $keyword)->orLike('pengarang', $keyword);
        }

        $data = [
            'buku'    => $bukuModel->findAll(),
            'jurusan' => $jurusan,
            'keyword' => $keyword,
            'user'    => session()->get()
        ];

        // CEK DI SINI: Jika kamu mau pakai desain Cyber, pastikan ini 'user_view'
        // Jika mau pakai desain putih, ganti jadi 'user_dashboard'
        return view('user_view', $data); 
    }
}