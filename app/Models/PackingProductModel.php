<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackingProductModel extends Model
{
    /**
     * @var string $table
     */
    protected $table = 'product_packing';

    /**
     * @var array $fillable
     */
    protected $fillable = [
        'product_id','packing_id','created_at','updated_at'
    ];
    use HasFactory;
}
