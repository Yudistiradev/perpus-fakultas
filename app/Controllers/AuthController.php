<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        // Kalau udah login, langsung lempar sesuai role
        if (session()->get('isLoggedIn')) {
            if (session()->get('username') == 'admin') {
                return redirect()->to('/dashboard');
            }
            return redirect()->to('/home');
        }
        return view('login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        
        // Ambil inputan dari form
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        // Cari user di database
        $data = $model->where('username', $username)->first();
        
        if ($data) {
            // Cek Password (Kalau lu pake password_hash, pake password_verify)
            // Tapi kalau di database masih plain text, pake perbandingan biasa ($pass == $data['password'])
            // Ini contoh pake verify biar aman (asumsi pas register udah di-hash)
            
            $pass = $data['password'];
            // Kalau password di DB belum di-hash (masih tulisan biasa), pake if ini:
            // if ($pass == $password) { 
            
            // Kalau password di DB udah hash, pake ini:
            if (password_verify($password, $pass) || $password == $pass) { // Gue kasih toleransi biar yg gak hash tetep bisa masuk
                
                $ses_data = [
                    'id_user'   => $data['id_user'], // Pastiin ini sesuai nama kolom ID di DB (id atau id_user)
                    'username'  => $data['username'],
                    'email'     => $data['email'],
                    'isLoggedIn'=> TRUE
                ];
                $session->set($ses_data);
                
                // --- BAGIAN PENTING: PENGATURAN ARAH (REDIRECT) ---
                
                // 1. Kalau username-nya 'admin', lempar ke Dashboard Admin
                if ($data['role'] == 'admin') {
                    return redirect()->to('/dashboard');
                }
                
                // 2. Selain admin (Mahasiswa/User Biasa), lempar ke Katalog Buku
                return redirect()->to('/home'); // <--- INI YANG KEMAREN SALAH ARAH
                
            } else {
                $session->setFlashdata('msg', 'Password Salah');
                return redirect()->to('/');
            }
        } else {
            $session->setFlashdata('msg', 'Username Tidak Ditemukan');
            return redirect()->to('/');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }

    public function register()
    {
        return view('register');
    }

    public function process_register()
    {
        $model = new UserModel();
        
        $data = [
            'username' => $this->request->getVar('username'),
            // Password kita hash biar aman
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'email'    => $this->request->getVar('email')
        ];
        
        $model->save($data);
        return redirect()->to('/');
    }
    public function profil()
{
    $session = session();
    $userModel = new \App\Models\UserModel();
    
    // Ambil data user terbaru dari database
    $data['user'] = $userModel->find($session->get('id_user'));
    
    return view('pengaturan_akun', $data);
}
}