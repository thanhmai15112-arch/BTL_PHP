<?php include 'ThanhPhan/Header.php'; ?>

<main class="edit-product-page">
  <h1 class="page-title">Sửa sản phẩm</h1>

  <div class="form-container">
    <form method="POST" action="Main.php?controller=quantri&action=sua_sanpham&id=<?= $san_pham['id']; ?>" class="product-form">

      <div class="form-grid">
        <div class="form-group">
          <label for="name">Tên sản phẩm</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($san_pham['name']); ?>" required>
        </div>

        <div class="form-group">
          <label for="price">Giá</label>
          <input type="number" id="price" name="price" value="<?= htmlspecialchars($san_pham['price']); ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label for="description">Mô tả</label>
        <textarea id="description" name="description"><?= htmlspecialchars($san_pham['description']); ?></textarea>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label for="image">Hình ảnh</label>
          <input type="text" id="image" name="image" value="<?= htmlspecialchars($san_pham['image']); ?>">
        </div>

        <div class="form-group">
          <label for="category_id">Danh mục</label>
          <select id="category_id" name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            <option value="1" <?= ($san_pham['category_id']==1)?'selected':''; ?>>Laptop</option>
            <option value="2" <?= ($san_pham['category_id']==2)?'selected':''; ?>>Điện thoại</option>
            <option value="3" <?= ($san_pham['category_id']==3)?'selected':''; ?>>Phụ kiện</option>
            <option value="4" <?= ($san_pham['category_id']==4)?'selected':''; ?>>Âm thanh</option>
            <option value="5" <?= ($san_pham['category_id']==5)?'selected':''; ?>>Khác</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="type">Phân loại</label>
        <select id="type" name="type" required>
          <option value="">-- Chọn phân loại --</option>
          <option value="new" <?= (isset($san_pham['type']) && $san_pham['type']=='new') ? 'selected' : ''; ?>>Sản phẩm mới</option>
          <option value="sale" <?= (isset($san_pham['type']) && $san_pham['type']=='sale') ? 'selected' : ''; ?>>Khuyến mãi</option>
          <option value="hot" <?= (isset($san_pham['type']) && $san_pham['type']=='hot') ? 'selected' : ''; ?>>Bán chạy</option>
          <option value="featured" <?= (isset($san_pham['type']) && $san_pham['type']=='featured') ? 'selected' : ''; ?>>Nổi bật</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">Cập nhật sản phẩm</button>
    </form>
  </div>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
