<?php
namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $table = 'vendors';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'name', 'description', 'lat', 'lng' , 'is_approved'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'user_id' => 'required|is_unique[vendors.user_id,id,{id}]',
        'name' => 'required|max_length[255]',
        'lat' => 'permit_empty|decimal',
        'lng' => 'permit_empty|decimal'
    ];
}