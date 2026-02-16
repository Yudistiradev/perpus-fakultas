<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\UserModel; // <--- WAJIB ADA INI

class BukuController extends BaseController
{
    protected $bukuModel;
    protected $userModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->userModel = new UserModel(); // Load Model User
    }

    // ================== BAGIAN BUKU ==================
    public function index()
    {
        $data = ['title' => 'Dashboard', 'buku' => $this->bukuModel->findAll()];
        return view('admin_dashboard', $data);
    }

    public function tambah() { return view('tambah_buku', ['title' => 'Tambah Buku']); }

    public function simpan()
    {
        $file = $this->request->getFile('sampul');
        $namaSampul = ($file->getError() == 4) ? 'default.jpg' : $file->getRandomName();
        if ($file->getError() != 4) $file->move('img', $namaSampul);

        $this->bukuModel->save([
            'judul' => $this->request->getVar('judul'), 'pengarang' => $this->request->getVar('pengarang'),
            'penerbit' => $this->request->getVar('penerbit'), 'tahun_terbit' => $this->request->getVar('tahun_terbit'),
            'stok' => $this->request->getVar('stok'), 'id_kategori' => $this->request->getVar('id_kategori'), 'sampul' => $namaSampul
        ]);
        return redirect()->to('/dashboard');
    }

    public function delete($id)
    {
        $buku = $this->bukuModel->find($id);
        if ($buku['sampul'] != 'default.jpg' && file_exists('img/' . $buku['sampul'])) unlink('img/' . $buku['sampul']);
        $this->bukuModel->delete($id);
        return redirect()->to('/dashboard');
    }

    public function edit($id) { return view('edit_buku', ['title' => 'Edit Buku', 'buku' => $this->bukuModel->find($id)]); }

    public function update($id)
    {
        $file = $this->request->getFile('sampul');
        if ($file->getError() == 4) { $namaSampul = $this->request->getVar('sampulLama'); } 
        else {
            $namaSampul = $file->getRandomName(); $file->move('img', $namaSampul);
            if ($this->request->getVar('sampulLama') != 'default.jpg') unlink('img/' . $this->request->getVar('sampulLama'));
        }
        $this->bukuModel->update($id, [
            'judul' => $this->request->getVar('judul'), 'pengarang' => $this->request->getVar('pengarang'),
            'penerbit' => $this->request->getVar('penerbit'), 'tahun_terbit' => $this->request->getVar('tahun_terbit'),
            'stok' => $this->request->getVar('stok'), 'id_kategori' => $this->request->getVar('id_kategori'), 'sampul' => $namaSampul
        ]);
        return redirect()->to('/dashboard');
    }

    // ================== BAGIAN DATA USER (SINI MASALAHNYA BIASANYA) ==================
    
    public function user()
    {
        $data = ['title' => 'Manajemen User', 'users' => $this->userModel->findAll()];
        return view('data_user', $data);
    }

    public function delete_user($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/data-user');
    }

    public function edit_user($id)
    {
        $data = ['title' => 'Edit User', 'user' => $this->userModel->find($id)];
        return view('edit_user', $data);
    }

    public function update_user($id)
    {
        $data = ['username' => $this->request->getVar('username'), 'email' => $this->request->getVar('email')];
        // Cek password diisi gak?
        if (!empty($this->request->getVar('password'))) {
            $data['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }
        $this->userModel->update($id, $data);
        return redirect()->to('/data-user');
    }

   public function dashboard_user()
    {
        $session = session();
        $bukuModel = new \App\Models\BukuModel();
        
        // 1. TANGKAP INPUTAN DARI URL (Search & Filter)
        $keyword = $this->request->getVar('keyword'); // Buat Pencarian
        $jurusan = $this->request->getVar('jurusan'); // Buat Filter Kategori

        // 2. MULAI QUERY BUKU
        // Kita gak langsung findAll(), tapi kita susun dulu syaratnya
        $builder = $bukuModel->select('*');

        // A. Kalau ada Filter Jurusan (1=TI, 2=SI, dst)
        if ($jurusan) {
            $builder->where('id_kategori', $jurusan);
        }

        // B. Kalau ada Pencarian Kata Kunci
        if ($keyword) {
            $builder->groupStart()
                ->like('judul', $keyword)
                ->orLike('pengarang', $keyword)
            ->groupEnd();
        }

        // C. Eksekusi Query (Ambil Datanya)
        $buku = $builder->orderBy('id_buku', 'DESC')->findAll();

        // 3. SIAPIN DATA BUAT DIKIRIM KE VIEW
        $data = [
            'title'   => 'Dashboard Mahasiswa',
            'buku'    => $buku,           // Data buku yg udah difilter
            'jurusan' => $jurusan,        // Biar tombol filternya nyala (active)
            'keyword' => $keyword,        // Biar search box tetep keisi tulisannya
            'user'    => [                // Data User buat Profil
                'username' => $session->get('username'),
                'email'    => $session->get('email'),
                'created_at' => date('Y-m-d') // Dummy date atau ambil dari DB kalau mau
            ]
        ];

        return view('user_dashboard', $data);
    }
}