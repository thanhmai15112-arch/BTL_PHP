<?php include 'ThanhPhan/Header.php'; ?>
<h1>🛒 Giỏ hàng của bạn</h1>

<div class="cart-container" style="display:flex; gap:30px;">

  <div class="cart-items" style="flex:2;">
    <?php 
      $subtotal = 0; 
      if (!empty($gio_hang)): 
    ?>
      <table style="width:100%; border-collapse:collapse;">
        <thead>
          <tr style="background:#f2f2f2;">
            <th style="padding:10px; border:1px solid #ccc;">STT</th>
            <th style="padding:10px; border:1px solid #ccc;">Sản phẩm</th>
            <th style="padding:10px; border:1px solid #ccc;">Đơn giá</th>
            <th style="padding:10px; border:1px solid #ccc;">Số lượng</th>
            <th style="padding:10px; border:1px solid #ccc;">Thành tiền</th>
            <th style="padding:10px; border:1px solid #ccc;">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php $stt=1; ?>
          <?php foreach ($gio_hang as $item): ?>
            <?php 
              $tong_item = $item['price'] * $item['quantity']; 
              $subtotal += $tong_item; 
            ?>
            <tr>
              <td style="padding:10px; border:1px solid #ccc; text-align:center;"><?php echo $stt++; ?></td>
              <td style="padding:10px; border:1px solid #ccc;">
                <img src="public/images/<?php echo htmlspecialchars($item['image']); ?>" width="60" style="border-radius:4px; vertical-align:middle;">
                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
              </td>
              <td style="padding:10px; border:1px solid #ccc; text-align:right;"><?php echo number_format($item['price']); ?> VNĐ</td>
              <td style="padding:10px; border:1px solid #ccc; text-align:center;">
                <form method="post" action="Main.php?controller=giohang&action=capnhat&id=<?php echo $item['id']; ?>">
                  <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" style="width:50px;">
                  <button type="submit">Cập nhật</button>
                </form>
              </td>
              <td style="padding:10px; border:1px solid #ccc; text-align:right;"><?php echo number_format($tong_item); ?> VNĐ</td>
              <td style="padding:10px; border:1px solid #ccc; text-align:center;">
                <a href="Main.php?controller=giohang&action=xoa&id=<?php echo $item['id']; ?>" style="color:red;">Xóa</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>Giỏ hàng trống.</p>
    <?php endif; ?>
  </div>

  <div class="cart-summary" style="flex:1; border:1px solid #ccc; padding:20px;">
    <h3>Tóm tắt đơn hàng</h3>
    <?php 
      $vat = $subtotal * 0.1; 
      $total = $subtotal + $vat;

      if (!empty($_SESSION['vouchers'])) {
          foreach ($_SESSION['vouchers'] as $voucher) {
              if ($voucher == 50 && $subtotal >= 500000) {
                  $total -= 50000;
                  echo "<p style='color:green;'>Áp dụng voucher 50K (-50,000 VNĐ)</p>";
              }
              if ($voucher == 10) {
                  $total = round($total * 0.9);
                  echo "<p style='color:green;'>Áp dụng voucher giảm 10%</p>";
              }
          }
      }
    ?>
    <p>Tạm tính: <?php echo number_format($subtotal); ?> VNĐ</p>
    <p>VAT (10%): <?php echo number_format($vat); ?> VNĐ</p>
    <p><strong>Tổng cộng sau giảm: <?php echo number_format($total); ?> VNĐ</strong></p>

    <form method="post" action="Main.php?controller=giohang&action=khuyenmai">
      <label>Nhập mã khuyến mãi:</label><br>
      <input type="text" name="promo_code" style="width:100%; padding:5px;">
      <button type="submit">Áp dụng</button>
    </form>

    <?php if (!empty($_SESSION['message'])): ?>
      <div style="color:blue; margin-top:10px;">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
      </div>
    <?php endif; ?>

    <div style="margin-top:20px;">
      <a href="Main.php?controller=thanhtoan&action=hienthi" 
         style="display:inline-block; padding:10px 20px; background:#2c3e50; color:#fff; text-decoration:none;">
        Tiến hành thanh toán
      </a>
    </div>
  </div>
</div>

<div style="display:flex; justify-content:space-between; margin-top:20px;"> 
  <a href="Main.php?controller=donhang&action=trangthai" 
     style="background-color:#2c3e50; color:white; padding:10px 20px; border:none; text-decoration:none; font-weight:bold;">
     Trạng thái đơn hàng
  </a>
</div>

<?php include 'ThanhPhan/Footer.php'; ?>
