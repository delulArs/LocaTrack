<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\VendorModel;
use App\Models\ProductModel;
use App\Models\OrderModel;

class AdminControllers extends BaseController
{
    // ---------- USERS ----------
    public function users()
    {
        return view('admin/users', ['users' => (new UserModel())->findAll()]);
    }
    public function saveUser()
    {
        $id = $this->request->getPost('id');
        $data = [
            'name' => esc($this->request->getPost('name')),
            'email' => esc($this->request->getPost('email')),
            'role' => esc($this->request->getPost('role'))
        ];
        if ($this->request->getPost('password'))
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        (new UserModel())->save($data);
        return redirect()->to('/admin/users')->with('msg', 'User saved');
    }
    public function deleteUser($id)
    {
        (new UserModel())->delete($id);
        return redirect()->to('/admin/users')->with('msg', 'User deleted');
    }

    // ---------- VENDORS ----------
    public function vendors()
    {
        return view('admin/vendors', [
            'vendors' => (new VendorModel())->select('vendors.*,users.email')
                ->join('users', 'users.id = vendors.user_id')->findAll()
        ]);
    }
    public function approveVendor($id)
    {
        (new VendorModel())->update($id, ['is_approved' => 1]);
        return redirect()->to('/admin/vendors')->with('msg', 'Vendor approved');
    }

    // ---------- PRODUCTS ----------
    public function products()
    {
        return view('admin/products', [
            'products' => (new ProductModel())->select('products.*,vendors.name as vendor')
                ->join('vendors', 'vendors.id = products.vendor_id')->findAll()
        ]);
    }

    // ---------- ORDERS ----------
    public function orders()
    {
        return view('admin/orders', [
            'orders' => (new OrderModel())->select('orders.*,users.name as customer,vendors.name as vendor')
                ->join('users', 'users.id = orders.user_id')
                ->join('vendors', 'vendors.id = orders.vendor_id')->findAll()
        ]);
    }
}