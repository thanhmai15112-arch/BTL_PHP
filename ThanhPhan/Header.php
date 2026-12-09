<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Website Bán Hàng</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; }
        header { background:#2c3e50; color:#fff; padding:15px 30px; display:flex; align-items:center; justify-content:space-between; }
        header h1 { margin:0; font-size:24px; }
        nav { margin-left:30px; }
        nav a { color:#ecf0f1; text-decoration:none; margin-right:15px; font-weight:bold; }
        nav a:hover { color:#f39c12; }
        .search-bar { margin-left:auto; }
        .search-bar input[type="text"] { padding:6px; width:200px; border:none; border-radius:4px; }
        .search-bar button { padding:6px 12px; background:#f39c12; border:none; border-radius:4px; color:#fff; font-weight:bold; cursor:pointer; }
        .search-bar button:hover { background:#d35400; }
    </style>
</head>
<body>
<header>
    <h1>🛒 Siêu Thị Trực Tuyến</h1>
    <nav>
        <a href="Main.php?controller=trangchu&action=hienthi">Trang chủ</a>
        <a href="Main.php?controller=sanpham&action=hienthi">Sản phẩm</a>
        <a href="Main.php?controller=giohang&action=hienthi">Giỏ hàng</a>
        <a href="Main.php?controller=thanhtoan&action=hienthi">Thanh toán</a>
        <a href="Main.php?controller=nguoidung&action=dang_nhap">Đăng nhập</a>
    </nav>

    <div class="search-bar">
        <form method="GET" action="Main.php" style="margin:0;">
            <input type="hidden" name="controller" value="sanpham">
            <input type="hidden" name="action" value="timkiem">

            <input type="text" placeholder="Tìm sản phẩm..." name="keyword">

            <select name="category_id" class="search-category">
                <option value="">Tất cả danh mục</option>
                <?php
              
                if (isset($conn)) {
                    $sql = "SELECT id, ten_danh_muc FROM danh_muc";
                    $result = mysqli_query($conn, $sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['id']}'>{$row['ten_danh_muc']}</option>";
                        }
                    }
                }
                ?>
            </select>

            <button type="submit">Tìm</button>
        </form>
    </div>
</header>

<main style="padding:20px;">
    
</main>
</body>
</html>
