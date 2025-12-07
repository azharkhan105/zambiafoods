<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackingModel extends Model
{
    /**
     * @var string $table
     */
    protected $table = 'packing';

    /**
     * @var array $fillable
     */
    protected $fillable = [
        'size','status','created_at','updated_at'
    ];
    use HasFactory;
}
