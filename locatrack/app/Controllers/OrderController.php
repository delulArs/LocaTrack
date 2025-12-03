<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class OrderController extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->where('customer_id', session('user_id'))->findAll();

        $data = [
            'orders' => $orders,
            'title' => 'My Orders',
        ];

        return view('orders/customer_index', $data);
    }

    public function create()
    {
        if (session('role') !== 'customer') {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $productId = $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('qty');

        if (!$productId || $qty <= 0) {
            return redirect()->back()->with('error', 'Invalid product or quantity.');
        }

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product || $product['stock'] < $qty) {
            return redirect()->back()->with('error', 'Product out of stock or quantity unavailable.');
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $total = $product['price'] * $qty;

        $orderId = $orderModel->insert([
            'customer_id' => session('user_id'),
            'vendor_id' => $product['vendor_id'],
            'total' => $total,
            'status' => 'Pending',
        ]);

        if (!$orderId) {
            return redirect()->back()->with('error', 'Failed to create order.');
        }

        $orderItemModel->insert([
            'order_id' => $orderId,
            'product_id' => $productId,
            'qty' => $qty,
            'price' => $product['price'],
        ]);

        $newStock = $product['stock'] - $qty;
        $productModel->update($productId, ['stock' => $newStock]);

        return redirect()->to('/orders')->with('msg', 'Order placed successfully! Check "My Orders" for status updates.');
    }

    public function cancel($orderId = null)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order || $order['customer_id'] !== session('user_id') || session('role') !== 'customer') {
            return redirect()->to('/orders')->with('error', 'Unauthorized or access denied.');
        }
        if ($order['status'] !== 'Pending') {
            return redirect()->to('/orders')->with('error', 'Order cannot be cancelled. Status is ' . $order['status'] . '.');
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

        return redirect()->to('/orders')->with('msg', "Order #{$orderId} has been cancelled and stock returned to inventory.");
    }
}