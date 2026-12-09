<?php include 'ThanhPhan/Header.php'; ?>

<main class="login-page">
  <div class="login-card">
    <h1>Đăng nhập</h1>
    <form method="post" action="Main.php?controller=nguoidung&action=xu_ly_dang_nhap">
      <div class="form-group">
        <input type="text" name="username" placeholder="👤 Tên đăng nhập" required>
      </div>
      <div class="form-group">
        <input type="password" name="password" placeholder="🔒 Mật khẩu" required>
      </div>
      <button type="submit" class="btn-login">Đăng nhập</button>
    </form>
    <p class="register-link">
      Bạn chưa có tài khoản? 
      <a href="Main.php?controller=nguoidung&action=dang_ky">Đăng ký ngay</a>
    </p>
  </div>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
