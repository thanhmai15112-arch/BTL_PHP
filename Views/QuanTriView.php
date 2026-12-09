<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Bạn không có quyền truy cập trang quản trị!";
    exit;
}
?>

<?php include 'ThanhPhan/Header.php'; ?>

<main class="admin-page">
  <h1 class="page-title">Trang quản trị siêu thị trực tuyến</h1>

  <nav class="admin-nav">
    <a href="Main.php?controller=quantri&action=sanpham">Quản lý sản phẩm</a>
    <a href="Main.php?controller=quantri&action=donhang">Quản lý đơn hàng</a>
    <a href="Main.php?controller=quantri&action=nguoidung">Quản lý người dùng</a>
    <a href="Main.php?controller=quantri&action=tonkho">Quản lý tồn kho</a>
    <a href="Main.php?controller=quantri&action=doanhthu">Quản lý doanh thu</a>
  </nav>

  <!-- Quản lý sản phẩm -->
  <?php if (isset($danh_sach_san_pham)) : ?>
    <section class="admin-section">
      <h2>Danh sách sản phẩm</h2>
      <a href="Main.php?controller=quantri&action=them_sanpham" class="btn-add">+ Thêm sản phẩm mới</a>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Tồn kho</th>
            <th>Hình ảnh</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($danh_sach_san_pham as $sp) : ?>
          <tr>
            <td><?= $sp['id']; ?></td>
            <td><?= htmlspecialchars($sp['name']); ?></td>
            <td><?= number_format($sp['price']); ?> VNĐ</td>
            <td><?= $sp['stock']; ?></td>
            <td>
              <img src="public/images/<?= htmlspecialchars($sp['image']); ?>" alt="<?= htmlspecialchars($sp['name']); ?>" class="product-img">
            </td>
            <td>
              <?php if ($sp['visible'] == 1): ?>
                <span class="status visible">Hiển thị</span>
              <?php else: ?>
                <span class="status hidden">Ẩn</span>
              <?php endif; ?>
            </td>
            <td>
              <a href="Main.php?controller=quantri&action=sua_sanpham&id=<?= $sp['id']; ?>">Sửa</a> |
              <a href="Main.php?controller=quantri&action=xoa_sanpham&id=<?= $sp['id']; ?>">Xóa</a> |
              <?php if ($sp['visible'] == 1): ?>
                <a href="Main.php?controller=quantri&action=an_hien_sanpham&id=<?= $sp['id']; ?>&visible=0">Ẩn</a>
              <?php else: ?>
                <a href="Main.php?controller=quantri&action=an_hien_sanpham&id=<?= $sp['id']; ?>&visible=1">Hiện</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>

  <!-- Quản lý đơn hàng -->
  <?php if (isset($danh_sach_don_hang)) : ?>
    <section class="admin-section">
      <h2>Danh sách đơn hàng</h2>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($danh_sach_don_hang as $dh) : ?>
          <tr>
            <td><?= $dh['id']; ?></td>
            <td><?= $dh['user_id']; ?></td>
            <td><?= number_format($dh['total']); ?> VNĐ</td>
            <td><?= htmlspecialchars($dh['status']); ?></td>
            <td><?= $dh['created_at']; ?></td>
            <td>
              <a href="Main.php?controller=quantri&action=xem_donhang&id=<?= $dh['id']; ?>">Xem</a> |
              <a href="Main.php?controller=quantri&action=capnhat_donhang&id=<?= $dh['id']; ?>">Cập nhật trạng thái</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>

  <!-- Quản lý người dùng -->
  <?php if (isset($danh_sach_nguoi_dung)) : ?>
    <section class="admin-section">
      <h2>Danh sách người dùng</h2>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Quyền</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($danh_sach_nguoi_dung as $nd) : ?>
          <tr>
            <td><?= $nd['id']; ?></td>
            <td><?= htmlspecialchars($nd['username']); ?></td>
            <td><?= htmlspecialchars($nd['email']); ?></td>
            <td><?= htmlspecialchars($nd['role']); ?></td>
            <td>
              <a href="Main.php?controller=quantri&action=sua_nguoidung&id=<?= $nd['id']; ?>">Sửa</a> |
              <a href="Main.php?controller=quantri&action=xoa_nguoidung&id=<?= $nd['id']; ?>">Xóa</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>

  <!-- Quản lý tồn kho -->
  <?php if (isset($danh_sach_san_pham) && $action === 'tonkho') : ?>
    <section class="admin-section">
      <h2>Quản lý tồn kho</h2>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Tồn kho</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($danh_sach_san_pham as $sp) : ?>
          <tr>
            <td><?= $sp['id']; ?></td>
            <td><?= htmlspecialchars($sp['name']); ?></td>
            <td><?= $sp['stock']; ?></td>
            <td>
              <a href="Main.php?controller=quantri&action=capnhat_tonkho&id=<?= $sp['id']; ?>">Cập nhật tồn kho</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>

  <?php if (isset($tong_doanh_thu)) : ?>
    <section class="admin-section">
      <h2>Báo cáo doanh thu</h2>
      <p><strong>Tổng doanh thu:</strong> <?= number_format($tong_doanh_thu); ?> VNĐ</p>

      <?php if (isset($doanh_thu_theo_sp)) : ?>
      <h3>Doanh thu theo sản phẩm</h3>
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Doanh thu</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($doanh_thu_theo_sp as $sp) : ?>
          <tr>
            <td><?= $sp['id']; ?></td>
            <td><?= htmlspecialchars($sp['name']); ?></td>
            <td><?= number_format($sp['doanh_thu']); ?> VNĐ</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>

      <canvas id="chartDoanhThu" width="600" height="300"></canvas>
    </section>
  <?php endif; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  <?php if (isset($doanh_thu_theo_sp)) : ?>
  const ctx = document.getElementById('chartDoanhThu').getContext('2d');
  const chartDoanhThu = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_column($doanh_thu_theo_sp, 'name')); ?>,
      datasets: [{
        label: 'Doanh thu theo sản phẩm (VNĐ)',
        data: <?= json_encode(array_column($doanh_thu_theo_sp, 'doanh_thu')); ?>,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Biểu đồ doanh thu theo sản phẩm'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return value.toLocaleString() + ' VNĐ';
            }
          }
        }
      }
    }
  });
  <?php endif; ?>
</script>
