<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetailsModel extends Model
{
    /**
     * @var string $table
     */
    protected $table = 'order_details';

    /**
     * @var array $fillable
     */
    protected $fillable = [
        'order_id', 'product_id', 'quantity', 'packing_id', 'price', 'created_at', 'updated_at'
    ];
    use HasFactory;
}
