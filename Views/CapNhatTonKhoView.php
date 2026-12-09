<?php include 'ThanhPhan/Header.php'; ?>

<main class="admin-page">
  <h1 class="page-title">Cập nhật tồn kho</h1>

  <form method="POST" action="Main.php?controller=quantri&action=capnhat_tonkho">
   
    <input type="hidden" name="id" value="<?= $san_pham['id']; ?>">

    <div class="form-group">
      <label>Sản phẩm:</label>
      <input type="text" value="<?= htmlspecialchars($san_pham['name']); ?>" disabled>
    </div>

    <div class="form-group">
      <label>Số lượng thêm/bớt:</label>
      <input type="number" name="so_luong" required>
    </div>

    <button type="submit" class="btn-add">Cập nhật</button>
  </form>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
