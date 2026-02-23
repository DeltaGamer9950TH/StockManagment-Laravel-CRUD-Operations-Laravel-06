<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้าใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>เพิ่มสินค้าใหม่ (Add New Product)</h4>
        </div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST">
                @csrf <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>รหัสสินค้า (Product Code) *</label>
                        <input type="text" name="product_code" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>ชื่อสินค้า (Name) *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>ราคาขาย (Price) *</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>ต้นทุน (Cost Price)</label>
                        <input type="number" step="0.01" name="cost_price" class="form-control" value="0">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>จำนวนในคลัง (Stock) *</label>
                        <input type="number" name="stock_quantity" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>หมวดหมู่ (Category)</label>
                        <input type="text" name="category" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>แบรนด์ (Brand)</label>
                        <input type="text" name="brand" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>รายละเอียด (Description)</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <input type="hidden" name="is_active" value="1">

                <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">ยกเลิก</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>