<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    /**
     * @var string $table
     */
    protected $table = 'products';
    /**
     * @var array $fillable
     */
    protected $fillable = [
        'name', 'amount', 'description', 'status', 'image_url', 'created_at', 'updated_at'
    ];
    use HasFactory;
}
