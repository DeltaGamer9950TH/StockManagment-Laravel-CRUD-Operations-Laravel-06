<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// หน้าแรกของเว็บ (ตั้งให้วิ่งไปที่หน้ารายการสินค้าเลยก็ได้ครับ)
Route::get('/', function () {
    return redirect()->route('products.index');
});

// สร้าง Route แบบ Resource (มันจะสร้าง URL ให้เราครบทั้ง CRUD อัตโนมัติ)
Route::resource('products', ProductController::class);