<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
        // Pastikan session sudah dijalankan
        $session = session();

        // Ambil data dari session (sesuaikan dengan nama key saat set session di proses login)
        $data = [
            'username'   => $session->get('username'),
            'role'       => $session->get('role'),
            'email'      => $session->get('email'),
            'login_time' => $session->get('login_time'),
            'status'     => 'Sudah Login'
        ];

        // Tampilkan view profile dengan membawa data
        return view('profile_view', $data);
    }
}