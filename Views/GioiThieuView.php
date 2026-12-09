<style>
  body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    background: #f9f9f9;
    color: #333;
  }

  h2 {
    color: #2c3e50;
    margin-bottom: 10px;
  }

  ul {
    list-style: none;
    padding: 0;
  }

  ul li {
    background: #fff;
    border: 1px solid #ddd;
    margin-bottom: 15px;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  ul li h3 {
    margin: 0 0 8px;
    color: #2980b9;
  }

  ul li p {
    margin: 0 0 8px;
  }

  ul li small {
    color: #777;
  }

  .admin-section {
    background: #fff;
    border: 1px solid #ddd;
    padding: 20px;
    margin-top: 30px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  .admin-section h2 {
    margin-top: 0;
    color: #27ae60;
  }

  .admin-section label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
  }

  .admin-section input[type="text"],
  .admin-section textarea,
  .admin-section select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }

  .admin-section button {
    margin-top: 15px;
    padding: 10px 20px;
    background: #27ae60;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
  }

  .admin-section button:hover {
    background: #219150;
  }
</style>

<h2>📖 Danh sách bài viết</h2>

<?php if (!empty($danh_sach_bai_viet)): ?>
  <ul>
    <?php foreach ($danh_sach_bai_viet as $post): ?>
      <li>
        <h3><?= htmlspecialchars($post['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($post['body'] ?? '')) ?></p>
        <small>Loại: <?= htmlspecialchars($post['type']) ?></small><br>
        <small>Ngày đăng: <?= htmlspecialchars($post['created_at']) ?></small>
      </li>
    <?php endforeach; ?>
  </ul>
<?php else: ?>
  <p>Chưa có bài viết nào.</p>
<?php endif; ?>

<?php if ($role === 'admin'): ?>
<section class="admin-section">
  <h2>✍️ Viết và đăng bài</h2>
  <form action="Main.php?controller=gioithieu&action=dangbai" method="post">
    <label for="tieu_de">Tiêu đề:</label>
    <input type="text" id="tieu_de" name="tieu_de" required>

    <label for="noi_dung">Nội dung:</label>
    <textarea id="noi_dung" name="noi_dung" rows="8"></textarea>

    <label for="type">Loại nội dung:</label>
    <select id="type" name="type" required>
      <option value="bai_viet">Bài viết</option>
      <option value="khuyen_mai">Khuyến mãi</option>
      <option value="banner">Banner</option>
    </select>

    <button type="submit">Đăng bài</button>
  </form>
</section>
<?php endif; ?>
