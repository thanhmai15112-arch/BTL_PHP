<?php include 'ThanhPhan/Header.php'; ?>

<main>
  
  <section class="intro">
    <h1>Danh sách sản phẩm</h1>
    <p>Khám phá các sản phẩm mới nhất tại siêu thị trực tuyến!</p>
  </section>

  <section class="featured-products">
    <h2>Tất cả sản phẩm</h2>
    <div class="san-pham">
      <?php foreach ($danh_sach_san_pham as $sp): ?>
        <div class="product-card">
          <img src="public/images/<?php echo htmlspecialchars($sp['image']); ?>" 
               alt="<?php echo htmlspecialchars($sp['name']); ?>">
          <h3><?php echo htmlspecialchars($sp['name']); ?></h3>
          <p class="price"><?php echo number_format($sp['price']); ?> VNĐ</p>
          <a href="Main.php?controller=giohang&action=them&id=<?php echo $sp['id']; ?>" class="btn-add">
            Thêm vào giỏ
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
