<?php include 'ThanhPhan/Header.php'; ?>

<main class="order-detail-admin">
  <h1 class="page-title">Chi tiết đơn hàng #<?= $donhang['id']; ?></h1>

  <div class="order-card">
    <h2>Thông tin khách hàng</h2>
    <p><strong>Họ tên:</strong> <?= htmlspecialchars($donhang['ho_ten']); ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($donhang['email']); ?></p>
    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($donhang['so_dt']); ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($donhang['dia_chi']); ?></p>

    <h2>Phương thức thanh toán</h2>
    <p><?= htmlspecialchars($donhang['phuong_thuc']); ?></p>

    <h2>Sản phẩm trong đơn</h2>
    <ul>
      <?php foreach ($donhang['san_pham'] as $sp): ?>
        <li><?= $sp['name']; ?> - SL: <?= $sp['quantity']; ?> - Giá: <?= number_format($sp['price']); ?> VNĐ</li>
      <?php endforeach; ?>
    </ul>

    <p><strong>Tổng tiền:</strong> <?= number_format($donhang['total']); ?> VNĐ</p>
    <p><strong>Trạng thái:</strong> <?= $donhang['status']; ?></p>
  </div>

  <a href="Main.php?controller=quantri&action=capnhat_donhang&id=<?= $donhang['id']; ?>" class="btn-status">Cập nhật trạng thái</a>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
