<?php 
include 'ThanhPhan/Header.php'; 
$step = $_GET['step'] ?? 1;
?>

<main class="register-page">
  <div class="register-card">
    <h1>Đăng ký tài khoản</h1>

    <!-- Thanh tiến trình -->
    <div class="register-steps">
      <span class="step <?= $step==1 ? 'active' : ''; ?>">1. Thiết lập tài khoản</span>
      <span class="step <?= $step==2 ? 'active' : ''; ?>">2. Thông tin cá nhân</span>
      <span class="step <?= $step==3 ? 'active' : ''; ?>">3. Hoàn tất</span>
    </div>

    <?php if ($step == 1): ?>
      <form method="post" action="Main.php?controller=nguoidung&action=dang_ky&step=2">
        <input type="text" name="username" placeholder="👤 Tên đăng nhập" required>
        <input type="email" name="email" placeholder="📧 Email" required>
        <input type="password" name="password" placeholder="🔒 Mật khẩu" required>
        <input type="password" name="confirm_password" placeholder="🔒 Xác nhận mật khẩu" required>
        <button type="submit" class="btn-next">Tiếp tục</button>
      </form>

    <?php elseif ($step == 2): ?>
      <?php
        $_SESSION['reg_username'] = $_POST['username'];
        $_SESSION['reg_email']    = $_POST['email'];
        $_SESSION['reg_password'] = $_POST['password'];
      ?>
      <form method="post" action="Main.php?controller=nguoidung&action=xu_ly_dang_ky">
        <input type="text" name="fullname" placeholder="👤 Họ tên" required>
        <input type="text" name="phone" placeholder="📱 Số điện thoại" required>
        <input type="text" name="address" placeholder="📍 Địa chỉ" required>
        <select name="role">
          <option value="customer" selected>Khách hàng</option>
          <option value="admin">Quản trị viên</option>
        </select>
        <button type="submit" class="btn-next">Hoàn tất</button>
      </form>
    <?php endif; ?>

    <p class="login-link">
      Bạn đã có tài khoản? <a href="Main.php?controller=nguoidung&action=dang_nhap">Đăng nhập ngay</a>
    </p>
  </div>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
