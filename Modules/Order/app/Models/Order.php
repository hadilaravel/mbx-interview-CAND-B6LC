<?php

namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Modules\Order\app\Enum\OrderEnum;
use Modules\OrderItem\Models\OrderItem;
use Modules\User\Models\User;

// use Modules\Order\Database\Factories\OrderFactory;

class Order extends Model
{
    use HasFactory;


    protected $fillable = [
      'user_id',
      'total_price',
      'status',
    ];


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function finalPrice()
    {
        $this->total_price = $this->orderItems()->sum(DB::raw('quantity * price'));
    }

    public function isEditable()
    {
        return $this->status !== OrderEnum::Shipped;
    }

}
