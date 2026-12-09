<?php include 'ThanhPhan/Header.php'; ?>

<main class="update-order-page">
  <h1 class="page-title">Cập nhật đơn hàng #<?= $chi_tiet['id']; ?></h1>

  <div class="order-info-card">
    <p><strong>ID đơn hàng:</strong> <?= $chi_tiet['id']; ?></p>
    <p><strong>Khách hàng:</strong> <?= $chi_tiet['user_id']; ?></p>
    <p><strong>Tổng tiền:</strong> <?= number_format($chi_tiet['total']); ?> VNĐ</p>
    <p><strong>Ngày tạo:</strong> <?= $chi_tiet['created_at']; ?></p>
  </div>

  <form method="POST" action="Main.php?controller=quantri&action=capnhat_donhang&id=<?= $chi_tiet['id']; ?>" class="update-form">
    <label for="status">Trạng thái đơn hàng:</label>
    <select name="status" id="status" required>
      <option value="dang_xu_ly" <?= $chi_tiet['status'] === 'dang_xu_ly' ? 'selected' : ''; ?>>Đang xử lý</option>
      <option value="da_thanh_toan" <?= $chi_tiet['status'] === 'da_thanh_toan' ? 'selected' : ''; ?>>Đã thanh toán</option>
      <option value="shipping" <?= $chi_tiet['status'] === 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
      <option value="hoan_thanh" <?= $chi_tiet['status'] === 'hoan_thanh' ? 'selected' : ''; ?>>Hoàn thành</option>
      <option value="huy" <?= $chi_tiet['status'] === 'huy' ? 'selected' : ''; ?>>Hủy</option>
    </select>

    <button type="submit" class="btn-submit">Cập nhật trạng thái</button>
  </form>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
