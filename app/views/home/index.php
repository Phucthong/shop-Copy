<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ | Shop Giày Nam</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body>

<!-- HEADER / NAVIGATION -->
<header class="main-header">
    <div class="container">
        <div class="logo">
        <div class="logo">
            
    <a href="/">
        <img src="/images/logo.jpg" alt="Logo">
        <span class="logo-text">GIAYPRO</span>
    </a>
</div>

        </div>
        <nav class="main-nav">
            <a href="/">Trang chủ</a>
            <a href="/products">Sản phẩm</a>
            <a href="/contact">Liên hệ</a>

            </a>

            <?php if (isset($_SESSION['user'])): ?>
                <a href="/orders/history">Đơn hàng</a>
                <a href="/auth/profile"><?= htmlspecialchars($_SESSION['user']['name']) ?></a>
                <a href="/auth/logout">Đăng xuất</a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="/admin">Quản trị</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/auth/login">Đăng nhập</a>
                <a href="/auth/register">Đăng ký</a>
                <a href="/cart"> <a href="/cart">🛒 </a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- BANNER -->
<div class="banner">
    <img src="/images/banner.jpg" alt="Sản phẩm hot">
    <div class="banner-text">
        <h1>HOT TREND 2025</h1>
        <p>Khám phá bộ sưu tập giày nam mới nhất</p>
        <a href="<?= isset($_SESSION['user']) ? '/products' : '/auth/login' ?>" class="btn">Mua ngay</a>
    </div>
</div>

<!-- DANH SÁCH SẢN PHẨM -->
<section class="section products">
    <h2>Sản phẩm nổi bật</h2>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="price"><?= number_format($product['price']) ?>đ</p>
                <a href="<?= isset($_SESSION['user']) ? '/cart/add/' . $product['id'] : '/auth/login' ?>" class="btn btn-sm">Mua hàng</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- FOOTER -->
<footer class="main-footer">
    <div class="container footer-grid">

        <!-- Cột 1: Thông tin liên hệ -->
        <div class="footer-col">
            <h3>GiàyNam.vn</h3>
            <p><i class="fas fa-map-marker-alt"></i> 135 Điện Biên Phủ,Q.Thanh Khê, TP.Đà Nẵng</p>
            <p><i class="fas fa-phone"></i> 09189090</p>
            <p><i class="fas fa-envelope"></i> chinh3@GIAYPRO</p>
        </div>

        <!-- Cột 2: Liên kết nhanh -->
        <div class="footer-col">
            <h4>Liên kết</h4>
            <ul>
                <li><a href="/">Trang chủ</a></li>
                <li><a href="/products">Sản phẩm</a></li>
                <li><a href="/contact">Liên hệ</a></li>
                <li><a href="/cart">Giỏ hàng</a></li>
            </ul>
        </div>

        <!-- Cột 3: Mạng xã hội -->
        <div class="footer-col">
            <h4>Kết nối với chúng tôi</h4>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
                <a href="#"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </div>

    <!-- Dòng bản quyền -->
    <div class="copyright">
        <p>&copy; <?= date('Y') ?> GIAYPRO shop</p>
    </div>
</footer>

