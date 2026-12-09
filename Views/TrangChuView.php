<?php include 'ThanhPhan/Header.php'; ?>

<link rel="stylesheet" href="public/css/home.css">

<main>
  <div class="main-content">

    <div class="banner-slider">
  <div class="slides">
    <div class="slide"><img src="public/images/banner1.jpg" alt="Banner 1"></div>
    <div class="slide"><img src="public/images/banner2.jpg" alt="Banner 2"></div>
    <div class="slide"><img src="public/images/banner3.jpg" alt="Banner 3"></div>
  </div>

  <button class="prev">&#10094;</button>
  <button class="next">&#10095;</button>

  <div class="dots">
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</div>

<script>
let index = 0;
const slides = document.querySelector('.slides');
const dots = document.querySelectorAll('.dot');
const totalSlides = document.querySelectorAll('.slide').length;

function showSlide(i) {
  index = i;
  slides.style.transform = `translateX(-${i * 100}%)`;
  dots.forEach(dot => dot.classList.remove('active'));
  dots[i].classList.add('active');
}

document.querySelector('.prev').onclick = () => {
  index = (index > 0) ? index - 1 : totalSlides - 1;
  showSlide(index);
};
document.querySelector('.next').onclick = () => {
  index = (index < totalSlides - 1) ? index + 1 : 0;
  showSlide(index);
};

dots.forEach((dot, i) => {
  dot.onclick = () => showSlide(i);
});

setInterval(() => {
  index = (index < totalSlides - 1) ? index + 1 : 0;
  showSlide(index);
}, 5000);

showSlide(0);
</script>

    <section class="intro">
      <h1>Siêu thị trực tuyến</h1>
      <p>Chào mừng bạn đến với website mua sắm!</p>
    </section>

    <section class="voucher-section">
  <?php if (empty($_SESSION['vouchers']) || !in_array(50, $_SESSION['vouchers'])): ?>
    <div class="voucher-card">
      <h3>Voucher 50K</h3>
      <p>Áp dụng cho đơn hàng từ 500K</p>
      <a href="Main.php?controller=trangchu&action=luuVoucher&id=50" class="btn-get">
        Lấy ngay
      </a>
    </div>
  <?php endif; ?>

  <?php if (empty($_SESSION['vouchers']) || !in_array(10, $_SESSION['vouchers'])): ?>
    <div class="voucher-card">
      <h3>Giảm 10%</h3>
      <p>Cho sản phẩm điện tử</p>
      <a href="Main.php?controller=trangchu&action=luuVoucher&id=10" class="btn-get">
        Lấy ngay
      </a>
    </div>
  <?php endif; ?>

  <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert">
      <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>
</section>

    <section class="featured-products">
      <h2>Sản phẩm nổi bật</h2>
      <div class="san-pham">
        <?php foreach ($san_pham_noi_bat as $sp): ?>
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
  </div>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
