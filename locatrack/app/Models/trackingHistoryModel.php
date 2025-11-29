<?php
namespace App\Models;

use CodeIgniter\Model;

class TrackingHistoryModel extends Model
{
    protected $table = 'tracking_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'status', 'note'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'order_id' => 'required|integer',
        'status' => 'required|in_list[Pending,Preparing,Ready for Pickup,Completed,Cancelled]'
    ];
}