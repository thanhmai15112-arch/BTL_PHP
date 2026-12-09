<?php include 'ThanhPhan/Header.php'; ?>

<main>
  <h1 class="page-title">Sửa thông tin người dùng</h1>

  <form method="POST" action="Main.php?controller=quantri&action=sua_nguoidung&id=<?= $nd['id']; ?>">
    <label>Tên đăng nhập:</label>
    <input type="text" name="username" value="<?= $nd['username']; ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $nd['email']; ?>" required><br>

    <label>Quyền:</label>
    <select name="role" required>
      <option value="admin" <?= $nd['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
      <option value="customer" <?= $nd['role'] === 'customer' ? 'selected' : ''; ?>>Khách hàng</option>
    </select><br><br>

    <button type="submit" class="btn-add">Cập nhật người dùng</button>
  </form>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
