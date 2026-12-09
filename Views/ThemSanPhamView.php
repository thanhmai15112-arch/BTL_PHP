<?php include 'ThanhPhan/Header.php'; ?>

<main class="add-product-page">
  <h1 class="page-title">Thêm sản phẩm mới</h1>

  <div class="form-container">
    <form method="POST" action="Main.php?controller=quantri&action=them_sanpham" class="product-form">

      <div class="form-grid">
        <div class="form-group">
          <label for="name">Tên sản phẩm</label>
          <input type="text" id="name" name="name" placeholder="Nhập tên sản phẩm" required>
        </div>

        <div class="form-group">
          <label for="price">Giá</label>
          <input type="number" id="price" name="price" placeholder="Nhập giá sản phẩm" required>
        </div>
      </div>

      <div class="form-group">
        <label for="description">Mô tả</label>
        <textarea id="description" name="description" placeholder="Mô tả chi tiết sản phẩm"></textarea>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label for="image">Hình ảnh</label>
          <input type="text" id="image" name="image" placeholder="Tên file ảnh hoặc URL">
        </div>

        <div class="form-group">
          <label for="category_id">Danh mục</label>
          <select id="category_id" name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            <option value="1">Laptop</option>
            <option value="2">Điện thoại</option>
            <option value="3">Phụ kiện</option>
            <option value="4">Âm thanh</option>
            <option value="5">Khác</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="type">Phân loại</label>
        <select id="type" name="type" required>
          <option value="">-- Chọn phân loại --</option>
          <option value="new">Sản phẩm mới</option>
          <option value="sale">Khuyến mãi</option>
          <option value="hot">Bán chạy</option>
          <option value="featured">Nổi bật</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">Thêm sản phẩm</button>
    </form>
  </div>
</main>

<?php include 'ThanhPhan/Footer.php'; ?>
