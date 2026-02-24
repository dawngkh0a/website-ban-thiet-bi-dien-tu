<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $fillable = [
        'user_id',
        'order_statuses_id',
        'total_price',
        'shipping_address',
        'phone',
        'notes',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class,'users_id','id');
    }

     // Quan hệ với bảng order_statuses
     public function orderStatus()
     {
         return $this->belongsTo(OrderStatus::class, 'order_statuses_id', 'id');
     }
 
     // Quan hệ với bảng order_details
     public function orderDetails()
     {
         return $this->hasMany(OrderDetail::class, 'orders_id', 'id');
     }

}
