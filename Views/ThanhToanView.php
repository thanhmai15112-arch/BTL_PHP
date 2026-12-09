<?php include 'ThanhPhan/Header.php'; ?>

<main class="checkout-page">
  <h1 class="page-title">Thanh toán</h1>

  <div class="checkout-container">
    <form method="post" action="Main.php?controller=thanhtoan&action=xu_ly">

      <!-- Địa chỉ giao hàng -->
      <div class="checkout-card">
        <h2>Địa chỉ giao hàng</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="ho_ten" placeholder="Họ tên" required>
        <input type="text" name="dia_chi" placeholder="Địa chỉ" required>
        <input type="text" name="city" placeholder="Thành phố" required>
        <input type="text" name="so_dt" placeholder="Số điện thoại" required>
      </div>

      <!-- Phương thức giao hàng -->
      <div class="checkout-card">
        <h2>Phương thức giao hàng</h2>
        <div class="option">
          <label for="shipping_flat">Giao hàng thường (30,000đ)</label>
          <input type="radio" id="shipping_flat" name="shipping" value="flat" checked>
        </div>
        <div class="option">
          <label for="shipping_express">Giao hàng nhanh (60,000đ)</label>
          <input type="radio" id="shipping_express" name="shipping" value="express">
        </div>

        <h3>Ngày giờ giao hàng</h3>
        <input type="date" name="delivery_date" min="<?= date('Y-m-d') ?>" required>
        <input type="time" name="delivery_time" min="08:00" max="20:00" required>
        <small>Chỉ giao từ 8h đến 20h mỗi ngày</small>
      </div>

      <!-- Phương thức thanh toán -->
      <div class="checkout-card">
        <h2>Phương thức thanh toán</h2>
        <div class="option">
          <label for="pay_cod">Thanh toán khi nhận hàng</label>
          <input type="radio" id="pay_cod" name="phuong_thuc" value="COD" checked>
        </div>
        <div class="option">
          <label for="pay_bank">Chuyển khoản ngân hàng</label>
          <input type="radio" id="pay_bank" name="phuong_thuc" value="Bank">
        </div>
        <div class="option">
          <label for="pay_card">Thẻ tín dụng/ghi nợ</label>
          <input type="radio" id="pay_card" name="phuong_thuc" value="Card">
        </div>

        <div id="payment-detail" class="payment-detail"></div>
      </div>

      <!-- Đơn hàng -->
      <div class="checkout-card">
        <h2>Đơn hàng của bạn</h2>
        <?php if (!empty($gio_hang)) : ?>
          <ul class="order-list">
            <?php foreach ($gio_hang as $item): ?>
              <li class="cart-item">
                <img src="public/images/<?php echo htmlspecialchars($item['image']); ?>" 
                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                     class="cart-img">
                <div class="cart-info">
                  <span class="cart-name"><?php echo htmlspecialchars($item['name']); ?></span>
                  <span class="cart-qty">SL: <?php echo $item['quantity']; ?></span>
                  <span class="cart-price"><?php echo number_format($item['price']); ?> VNĐ</span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>

          <p><strong>Tạm tính:</strong> <?php echo number_format($tong_tien_data['subtotal']); ?> VNĐ</p>
          <p><strong>VAT (10%):</strong> <?php echo number_format($tong_tien_data['vat']); ?> VNĐ</p>
          <?php if (!empty($_SESSION['voucher_message'])): ?>
            <p><strong>Voucher:</strong> <?php echo $_SESSION['voucher_message']; ?></p>
          <?php endif; ?>
          <p class="order-total"><strong>Tổng cộng:</strong> <?php echo number_format($tong_tien_data['total']); ?> VNĐ</p>
        <?php else: ?>
          <p class="empty-cart">🛒 Giỏ hàng trống. Hãy thêm sản phẩm nhé!</p>
        <?php endif; ?>
        <button type="submit" class="btn-order">Đặt hàng ngay</button>
      </div>

    </form>
  </div>
</main>

<a href="Main.php?controller=donhang&action=trangthai" class="btn-status">Xem trạng thái đơn hàng</a>

<?php include 'ThanhPhan/Footer.php'; ?>

<script>
document.querySelectorAll('input[name="phuong_thuc"]').forEach(item => {
  item.addEventListener('change', function() {
    const detail = document.getElementById('payment-detail');
    detail.innerHTML = '';

    if (this.value === 'Bank') {
      detail.innerHTML = `
        <h4>Quét mã QR để thanh toán</h4>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=ThanhToan123" alt="QR Code">
      `;
    } else if (this.value === 'Card') {
      detail.innerHTML = `
        <h4>Thanh toán bằng thẻ tín dụng/ghi nợ</h4>
        <label>Ngân hàng:
          <select>
            <option>Vietcombank</option>
            <option>Techcombank</option>
            <option>ACB</option>
            <option>BIDV</option>
          </select>
        </label><br><br>
        <label>Số thẻ:
          <input type="text" placeholder="Nhập số thẻ" maxlength="16">
        </label>
      `;
    } else {
      detail.innerHTML = `<p>Bạn sẽ thanh toán khi nhận hàng.</p>`;
    }
  });
});
</script>
