<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    /**
     * @var string $table
     */
    protected $table = 'orders';

    /**
     * @var array $fillable
     */
    protected $fillable = [
        'customer_id', 'total_amount', 'discount', 'old_balance', 'final_amount', 'status', 'order_date', 'created_at', 'updated_at'
    ];
    use HasFactory;
}
