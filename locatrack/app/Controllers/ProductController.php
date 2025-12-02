<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    /**
     * Display all products for the logged-in vendor.
     */
    public function index()
    {
        // Must be a vendor to access this page
        if (session('role') !== 'vendor') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $model = new ProductModel();
        // Fetch the current vendor's ID from the session (assuming VendorModel maps user_id to vendor_id)
        $vendor = (new \App\Models\VendorModel())->where('user_id', session('user_id'))->first();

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

    /**
     * Handle saving new products or updating existing ones.
     */
    public function save()
    {
        // 1. Validation and Setup
        $model = new ProductModel();

        $rules = [
            'name' => 'required|max_length[255]',
            'price' => 'required|numeric',
            'stock' => 'permit_empty|integer',
            'category' => 'required', // Assuming category field is needed per ERD
            'description' => 'permit_empty',
            'product_id' => 'permit_empty|integer',
            'vendor_id' => 'required|integer' // hidden field
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Prepare Data
        $productId = $this->request->getPost('product_id');
        $data = [
            'id' => $productId,
            'vendor_id' => $this->request->getPost('vendor_id'),
            'name' => esc($this->request->getPost('name')),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock') ?? 0, // Default to 0 if null
            'category' => esc($this->request->getPost('category')),
            'description' => esc($this->request->getPost('description')),
        ];

        // 3. Handle File Upload (Image)
        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $newName = $imageFile->getRandomName();
            // Move file to the writable/uploads directory
            $imageFile->move(WRITEPATH . 'uploads/products', $newName);
            $data['image'] = $newName;
        }

        // 4. Save to Database
        if ($model->save($data)) {
            return redirect()->to('/products')->with('msg', 'Product saved successfully!');
        }

        return redirect()->back()->with('error', 'Error saving product.');
    }

    /**
     * Handle deleting a product.
     */
    public function delete($id = null)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        // Security check: ensure the product belongs to the logged-in vendor
        $vendor = (new \App\Models\VendorModel())->where('user_id', session('user_id'))->first();
        if (!$product || $product['vendor_id'] != $vendor['id']) {
            return redirect()->to('/products')->with('error', 'Product not found or access forbidden.');
        }

        $model->delete($id);

        return redirect()->to('/products')->with('msg', 'Product deleted successfully!');
    }
}