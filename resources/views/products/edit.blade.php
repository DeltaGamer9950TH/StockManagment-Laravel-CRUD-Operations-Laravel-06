<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4>แก้ไขข้อมูลสินค้า (Edit Product)</h4>
        </div>
        <div class="card-body">
            
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>รหัสสินค้า (Product Code) *</label>
                        <input type="text" name="product_code" class="form-control" value="{{ $product->product_code }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>ชื่อสินค้า (Name) *</label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>ราคาขาย (Price) *</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>จำนวนในคลัง (Stock) *</label>
                        <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>หมวดหมู่ (Category)</label>
                        <input type="text" name="category" class="form-control" value="{{ $product->category }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">อัปเดตข้อมูล</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">ยกเลิก</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>