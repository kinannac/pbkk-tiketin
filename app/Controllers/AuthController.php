<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();
        $email     = $this->request->getPost('email');
        $password  = $this->request->getPost('password');

        $user = $userModel->getUserWithRole($email);

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'    => $user['id'],
                'role_id'    => $user['role_id'],
                'role_name'  => $user['role_name'],
                'name'       => $user['name'],
                'email'      => $user['email'],
                'isLoggedIn' => true,
            ]);

            if (in_array($user['role_name'], ['super_admin', 'event_organizer'])) {
                return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['name'] . '!');
            }
            return redirect()->to('/')->with('success', 'Berhasil login!');
        }

        return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'required|min_length[9]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Pastikan email belum terdaftar dan semua kolom valid.');
        }

        $userModel = new UserModel();
        $userModel->save([
            'role_id'  => 4, // 4 = customer
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan Sign In.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}