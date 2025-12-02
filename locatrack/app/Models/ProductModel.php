<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['vendor_id', 'name', 'description', 'price', 'stock', 'image' , 'category'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'vendor_id' => 'required|integer',
        'name' => 'required|max_length[255]',
        'price' => 'required|decimal',
        'stock' => 'permit_empty|integer'
    ];
}