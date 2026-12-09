<?php include 'ThanhPhan/Header.php'; ?>

<main class="admin-page">
  <h1 class="page-title">Báo cáo doanh thu theo quý</h1>

  <!-- Tổng quan -->
  <section class="admin-section overview">
    <div class="overview-cards">
      <div class="card">
        <h3>Tổng doanh thu năm</h3>
        <p><?= number_format($doanh_thu_nam); ?> VNĐ</p>
      </div>
      <div class="card">
        <h3>Sản phẩm bán thực tế</h3>
        <p><?= number_format($san_pham_thuc_te); ?></p>
      </div>
      <div class="card">
        <h3>Sản phẩm bán dự kiến</h3>
        <p><?= number_format($san_pham_du_kien); ?></p>
      </div>
      <div class="card">
        <h3>Tổng đơn hàng</h3>
        <p><?= isset($tong_don_hang) ? number_format($tong_don_hang) : 0; ?></p>
      </div>
    </div>
  </section>

  <!-- Báo cáo Q4 -->
  <section class="admin-section">
    <h2>Báo cáo Q4</h2>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Tháng</th>
          <th>Doanh thu thực tế</th>
          <th>Doanh thu dự kiến</th>
          <th>Chênh lệch</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bao_cao_quy as $thang => $data): ?>
          <tr>
            <td><?= $thang; ?></td>
            <td><?= number_format($data['thuc_te']); ?> đ</td>
            <td><?= number_format($data['du_kien']); ?> đ</td>
            <td><?= number_format($data['thuc_te'] - $data['du_kien']); ?> đ</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <!-- Biểu đồ -->
  <section class="admin-section charts-grid">
    <div class="chart-box">
      <h2>Tỉ lệ doanh thu thực tế vs dự kiến</h2>
      <div class="chart-container"><canvas id="chartDoanhThuTyLe"></canvas></div>
    </div>
    <div class="chart-box">
      <h2>Xu hướng doanh thu theo tháng (<?= $nam_hien_tai; ?>)</h2>
      <div class="chart-container"><canvas id="chartDoanhThuThang"></canvas></div>
    </div>
  </section>
</main>

<link rel="stylesheet" href="public/css/doanhthu.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Pie chart: Tỉ lệ thực tế vs dự kiến
  new Chart(document.getElementById('chartDoanhThuTyLe'), {
    type: 'pie',
    data: {
      labels: ['Thực tế', 'Dự kiến'],
      datasets: [{
        data: [<?= $tong_doanh_thu_thuc_te; ?>, <?= $tong_doanh_thu_du_kien; ?>],
        backgroundColor: ['#2c3e50','#f1c40f']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' },
        title: { display: true, text: '📊 Tỉ lệ doanh thu', color: '#2c3e50' }
      }
    }
  });

  // Line chart: Xu hướng theo tháng
  new Chart(document.getElementById('chartDoanhThuThang'), {
    type: 'line',
    data: {
      labels: ['Th1','Th2','Th3','Th4','Th5','Th6','Th7','Th8','Th9','Th10','Th11','Th12'],
      datasets: [{
        label: 'Doanh thu theo tháng (VNĐ)',
        data: <?= json_encode($doanh_thu_theo_thang_nam); ?>,
        borderColor: '#2c3e50',
        tension: 0.3,
        fill: true,
        backgroundColor: 'rgba(44, 62, 80, 0.2)',
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        title: { display: true, text: '📈 Xu hướng theo tháng', color: '#2c3e50' }
      },
      scales: {
        y: { ticks: { callback: value => value.toLocaleString() + ' đ' } }
      }
    }
  });
</script>

<?php include 'ThanhPhan/Footer.php'; ?>
