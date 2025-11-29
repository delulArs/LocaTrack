<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\VendorModel;

class AuthController extends BaseController
{
    public function register()
    {
        // validate
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role' => 'in_list[customer,vendor]'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // insert user
        $userId = (new UserModel())->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role')
        ]);

        // if vendor, create vendors row
        if ($this->request->getPost('role') === 'vendor') {
            (new VendorModel())->insert([
                'user_id' => $userId,
                'name' => $this->request->getPost('name'),
           
            ]);
        }

        // auto-log them in
        session()->set([
            'logged_in' => true,
            'user_id' => $userId,
            'role' => $this->request->getPost('role')
        ]);
        return redirect()->to('/dashboard');
    }

    public function login()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();
        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials');
        }

        session()->set([
            'logged_in' => true,
            'user_id' => $user['id'],
            'role' => $user['role']
        ]);
        return redirect()->to('/dashboard');
    }
}