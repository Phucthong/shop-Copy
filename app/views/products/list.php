<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm | GiàyNam.vn</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php include 'app/views/layouts/header.php'; ?>

<main class="container">
    <h1>Danh sách sản phẩm</h1>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="price"><?= number_format($product['price']) ?>đ</p>
                <a href="/products/detail/<?= $product['id'] ?>" class="btn btn-sm">Xem chi tiết</a>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'app/views/layouts/footer.php'; ?>

</body>
</html>
