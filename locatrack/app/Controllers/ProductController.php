<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\VendorModel;

class ProductController extends BaseController
{
    public function index()
    {
        if (session('role') !== 'vendor') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $model = new ProductModel();
        $vendor = (new VendorModel())->where('user_id', session('user_id'))->first();

        if (!$vendor) {
            return redirect()->to('/dashboard')->with('error', 'Vendor profile not found.');
        }

        $data = [
            'products' => $model->where('vendor_id', $vendor['id'])->findAll(),
            'vendorId' => $vendor['id'],
            'title' => 'Manage Products',
        ];

        return view('products/index', $data);
    }

    public function save()
    {
        $model = new ProductModel();
        $rules = [
            'name' => 'required|max_length[255]',
            'price' => 'required|numeric',
            'stock' => 'permit_empty|integer',
            'category' => 'required',
            'description' => 'permit_empty',
            'product_id' => 'permit_empty|integer',
            'vendor_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productId = $this->request->getPost('product_id');
        $data = [
            'id' => $productId,
            'vendor_id' => $this->request->getPost('vendor_id'),
            'name' => esc($this->request->getPost('name')),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock') ?? 0,
            'category' => esc($this->request->getPost('category')),
            'description' => esc($this->request->getPost('description')),
        ];

        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $newName = $imageFile->getRandomName();

            $targetDir = FCPATH . 'uploads/products';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $imageFile->move($targetDir, $newName);
            $data['image'] = $newName;
        }

        if ($model->save($data)) {
            return redirect()->to('/products')->with('msg', 'Product saved successfully!');
        }

        return redirect()->back()->with('error', 'Error saving product.');
    }

    public function delete($id = null)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        $vendor = (new VendorModel())->where('user_id', session('user_id'))->first();
        if (!$product || $product['vendor_id'] != $vendor['id']) {
            return redirect()->to('/products')->with('error', 'Product not found or access forbidden.');
        }

        $model->delete($id);

        return redirect()->to('/products')->with('msg', 'Product deleted successfully!');
    }
}