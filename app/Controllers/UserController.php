<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // --- HALAMAN PROFIL ---
    public function profil()
    {
        $id = session()->get('id_user');
        
        // Kalau belum login, tendang ke depan
        if (!$id) {
            return redirect()->to('/');
        }

        $data = [
            'title' => 'Profil Saya',
            'user'  => $this->userModel->find($id)
        ];

        // Pastiin nama file view-nya bener (biasanya user_view.php atau profil.php)
        // Kalau error "Invalid file", ganti 'user_view' jadi nama file view profil lu.
        return view('user_view', $data); 
    }

    // --- PROSES UPDATE PROFIL (INI YANG KEMAREN ILANG) ---
    public function update_profil()
    {
        $id = session()->get('id_user');
        
        // 1. Ambil data inputan
        $data = [
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
        ];

        // 2. Cek kalau password diganti
        $passBaru = $this->request->getVar('password');
        if (!empty($passBaru)) {
            $data['password'] = password_hash($passBaru, PASSWORD_DEFAULT);
        }

        // 3. Update ke Database
        $this->userModel->update($id, $data);

        // 4. Update Session biar nama di layar langsung berubah
        session()->set([
            'username' => $data['username'],
            'email'    => $data['email']
        ]);

        // 5. Balik ke halaman profil
        return redirect()->to('/user/profil')->with('msg', 'Profil berhasil diperbarui!');
    }

} // <--- PASTIKAN KURUNG INI ADA DI PALING BAWAH