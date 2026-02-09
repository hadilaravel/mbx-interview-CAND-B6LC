<?php

namespace Modules\OrderItem\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\OrderItem\Database\Factories\OrderItemFactory;

class OrderItem extends Model
{
    use HasFactory;


    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];


}
