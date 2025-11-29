<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('welcome_message'); // keep CI4 default for now
    }

    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        helper('html');
        return view('auth/register');
    }

    public function dashboard()
    {
        // simple role redirect
        switch (session('role')) {
            case 'admin':
                return view('dashboard/admin');
            case 'vendor':
                return view('dashboard/vendor');
            default:
                return view('dashboard/customer');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}