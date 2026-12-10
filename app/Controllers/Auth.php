<?php

namespace App\Controllers;

class Auth extends BaseController
{
    
    public function index()
    {
        return view('auth/login');
    }


    public function login()
    {
        return view('auth/login');
    }

    
    public function attempt()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        
        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user && md5($password) === $user['password']) {
            
            
            $sessData = [
                'user_id'    => $user['id'],
                'nama'       => $user['nama'],
                'level'      => $user['level'],
                'isLoggedIn' => true,
            ];
            session()->set($sessData);

            
            return redirect()->to(base_url('buku/home'));
        }

        
        return redirect()->back()
                         ->withInput()
                         ->with('error', 'Email atau password salah.');
    }

    
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}