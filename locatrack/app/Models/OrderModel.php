<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'vendor_id', 'total', 'status'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'customer_id' => 'required|integer',
        'vendor_id' => 'required|integer',
        'total' => 'required|decimal',
        'status' => 'in_list[Pending,Preparing,Ready for Pickup,Completed,Cancelled]'
    ];

    public function insertOrderGetID(array $data)
    {
        $this->insert($data);
        return $this->getInsertID();
    }
}