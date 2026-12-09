<?php include 'ThanhPhan/Header.php'; ?>

<main class="order-detail">
  <h1 class="page-title">Chi tiết đơn hàng #<?php echo $donhang['id']; ?></h1>

  <div class="order-card">
    <section class="customer-info">
      <h2>📋 Thông tin khách hàng</h2>
      <p><strong>Họ tên:</strong> <?php echo !empty($donhang['ho_ten']) ? htmlspecialchars($donhang['ho_ten']) : 'Chưa có'; ?></p>
      <p><strong>Email:</strong> <?php echo !empty($donhang['email']) ? htmlspecialchars($donhang['email']) : 'Chưa có'; ?></p>
      <p><strong>Số điện thoại:</strong> <?php echo !empty($donhang['so_dt']) ? htmlspecialchars($donhang['so_dt']) : 'Chưa có'; ?></p>
      <p><strong>Địa chỉ:</strong> <?php echo !empty($donhang['dia_chi']) ? htmlspecialchars($donhang['dia_chi']) : 'Chưa có'; ?></p>
    </section>

    <section class="payment-info">
      <h2>💳 Phương thức thanh toán</h2>
      <p><?php echo !empty($donhang['phuong_thuc']) ? htmlspecialchars($donhang['phuong_thuc']) : 'Chưa có'; ?></p>
    </section>

    <section class="product-info">
      <h2>🛒 Sản phẩm trong đơn</h2>
      <?php if (!empty($donhang['san_pham'])): ?>
        <table class="product-table">
          <thead>
            <tr>
              <th>Ảnh</th>
              <th>Tên sản phẩm</th>
              <th>Số lượng</th>
              <th>Giá</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($donhang['san_pham'] as $sp): ?>
              <tr>
                <td><img src="public/images/<?php echo htmlspecialchars($sp['image']); ?>" 
                         alt="<?php echo htmlspecialchars($sp['name']); ?>" 
                         class="order-img"></td>
                <td><?php echo htmlspecialchars($sp['name']); ?></td>
                <td><?php echo $sp['quantity']; ?></td>
                <td><?php echo number_format($sp['price']); ?> VNĐ</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p>Không có sản phẩm nào trong đơn hàng.</p>
      <?php endif; ?>
    </section>

    <section class="total-info">
      <p class="order-total">
        <strong>Tổng tiền:</strong> 
        <?php echo isset($donhang['total']) ? number_format($donhang['total']) : '0'; ?> VNĐ
      </p>
    </section>
  </div>

  <a href="Main.php?controller=donhang&action=trangthai" class="btn-status">Xem trạng thái đơn hàng</a>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
