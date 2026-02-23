<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ชี้เป้าให้ Model ใช้ตารางชื่อนี้แทนชื่อเริ่มต้น
    protected $table = 'ecommerce_products';

    protected $fillable = [
        'product_code',
        'name',
        'description',
        'price',
        'cost_price',
        'stock_quantity',
        'category',
        'brand',
        'weight',
        'color',
        'is_active',
        'image_url',
    ];
}