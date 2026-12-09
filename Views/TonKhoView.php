<?php include 'ThanhPhan/Header.php'; ?>

<main class="admin-page">
  <h1 class="page-title">Quản lý tồn kho</h1>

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
      <?php foreach ($danh_sach_san_pham as $sp): ?>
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
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
