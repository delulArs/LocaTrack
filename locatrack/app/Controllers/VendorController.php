<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\VendorModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class VendorController extends Controller
{
    public function orders()
    {
        if (session('role') !== 'vendor') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $vendorModel = new VendorModel();
        $orderModel = new OrderModel();
        $userModel = new UserModel();

        $vendor = $vendorModel->where('user_id', session('user_id'))->first();
        if (!$vendor) {
            return redirect()->to('/dashboard')->with('error', 'Vendor profile not found.');
        }
        $vendorId = $vendor['id'];

        $orders = $orderModel->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $customerIds = array_column($orders, 'customer_id');
        $validCustomerIds = array_filter($customerIds);

        $customerMap = [];
        if (!empty($validCustomerIds)) {
            $customers = $userModel->whereIn('id', $validCustomerIds)->findAll();
            $customerMap = array_column($customers, 'name', 'id');
        }

        $data = [
            'orders' => $orders,
            'customerMap' => $customerMap,
            'title' => 'Incoming Orders',
        ];

        return view('vendor/orders', $data);
    }

    public function setOrderStatus($orderId = null)
    {
        if (session('role') !== 'vendor') {
            return redirect()->back()->with('error', 'Access denied.');
        }

        $status = $this->request->getPost('status');
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);
        $vendor = (new VendorModel())->where('user_id', session('user_id'))->first();

        if (!$order || $order['vendor_id'] != $vendor['id']) {
            return redirect()->back()->with('error', 'Order not found or unauthorized.');
        }

        if (!in_array($status, ['Pending', 'Preparing', 'Ready for Pickup', 'Completed', 'Cancelled'])) {
            return redirect()->back()->with('error', 'Invalid status update.');
        }

        $orderModel->update($orderId, ['status' => $status]);

        return redirect()->to('/vendor/orders')->with('msg', "Order #{$orderId} status updated to {$status}.");
    }

    public function cancelOrder($orderId = null)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        $vendor = (new VendorModel())->where('user_id', session('user_id'))->first();
        if (!$order || $order['vendor_id'] != $vendor['id']) {
            return redirect()->to('/vendor/orders')->with('error', 'Order not found or unauthorized.');
        }
        if (in_array($order['status'], ['Completed', 'Cancelled'])) {
            return redirect()->to('/vendor/orders')->with('error', 'Order is already marked as ' . $order['status'] . ' and cannot be cancelled.');
        }

        $orderModel->update($orderId, ['status' => 'Cancelled']);

        $orderItemModel = new OrderItemModel();
        $productModel = new ProductModel();
        $orderItems = $orderItemModel->where('order_id', $orderId)->findAll();

        foreach ($orderItems as $item) {
            $product = $productModel->find($item['product_id']);
            if ($product) {
                $newStock = $product['stock'] + $item['qty'];
                $productModel->update($product['id'], ['stock' => $newStock]);
            }
        }

        return redirect()->to('/vendor/orders')->with('msg', "Order #{$orderId} has been cancelled and stock returned to inventory.");
    }

    public function location()
    {
        return view('vendor/location', ['title' => 'Set Booth Location']);
    }
}