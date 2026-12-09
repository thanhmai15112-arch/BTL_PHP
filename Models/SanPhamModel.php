<?php
class SanPhamModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function layTatCa() {
        $sql = "SELECT * FROM products"; 
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy tất cả sản phẩm: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function layTheoId($id) {
        $sql = "SELECT * FROM products WHERE id=" . intval($id);
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy sản phẩm theo ID: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_assoc($result);
    }

    public function them($name, $description, $price, $image, $category_id, $visible = 1, $stock = 0, $type = 'new') {
    $sql = "INSERT INTO products (name, description, price, image, category_id, visible, stock, type)
            VALUES ('" . mysqli_real_escape_string($this->conn, $name) . "', 
                    '" . mysqli_real_escape_string($this->conn, $description) . "', 
                    '" . mysqli_real_escape_string($this->conn, $price) . "', 
                    '" . mysqli_real_escape_string($this->conn, $image) . "', 
                    " . intval($category_id) . ",
                    " . intval($visible) . ",
                    " . intval($stock) . ",
                    '" . mysqli_real_escape_string($this->conn, $type) . "')";
    if (!mysqli_query($this->conn, $sql)) {
        die("Lỗi thêm sản phẩm: " . mysqli_error($this->conn));
    }
    return true;
}

public function sua($id, $name, $description, $price, $image, $category_id, $visible = 1, $stock = null, $type = 'new') {
    $sql = "UPDATE products SET 
            name='" . mysqli_real_escape_string($this->conn, $name) . "', 
            description='" . mysqli_real_escape_string($this->conn, $description) . "', 
            price='" . mysqli_real_escape_string($this->conn, $price) . "', 
            image='" . mysqli_real_escape_string($this->conn, $image) . "', 
            category_id=" . intval($category_id) . ",
            visible=" . intval($visible) . ",
            type='" . mysqli_real_escape_string($this->conn, $type) . "'";

    if ($stock !== null) {
        $sql .= ", stock=" . intval($stock);
    }

    $sql .= " WHERE id=" . intval($id);

    if (!mysqli_query($this->conn, $sql)) {
        die("Lỗi sửa sản phẩm: " . mysqli_error($this->conn));
    }
    return true;
}


    public function xoa($id) {
        $sql = "DELETE FROM products WHERE id=" . intval($id);
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi xóa sản phẩm: " . mysqli_error($this->conn));
        }
        return true;
    }
    public function timKiem($keyword) {
        $keyword = mysqli_real_escape_string($this->conn, $keyword);
        $sql = "SELECT * FROM products WHERE visible=1 AND (name LIKE '%$keyword%' OR description LIKE '%$keyword%')";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi tìm kiếm sản phẩm: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function layTheoDanhMuc($category_id) {
        $sql = "SELECT * FROM products WHERE category_id=" . intval($category_id) . " AND visible=1";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy sản phẩm theo danh mục: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function capNhatTrangThai($id, $visible) {
        $sql = "UPDATE products SET visible=" . intval($visible) . " WHERE id=" . intval($id);
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi cập nhật trạng thái sản phẩm: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function laySanPhamHienThi() {
        $sql = "SELECT * FROM products WHERE visible=1";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy sản phẩm hiển thị: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function capNhatTonKho($id, $so_luong) {
        $sql = "UPDATE products SET stock = stock + " . intval($so_luong) . " WHERE id=" . intval($id);
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi cập nhật tồn kho: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function layTonKho($id) {
        $sql = "SELECT stock FROM products WHERE id=" . intval($id);
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy tồn kho: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_assoc($result)['stock'];
    }
public function timKiemTheoGia($gia) {
    $sql = "SELECT * FROM sanpham WHERE price = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $gia);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

    public function thongKeDoanhThuTheoSanPham($id) {
        $sql = "SELECT SUM(od.quantity * od.price) as doanh_thu
                FROM order_details od
                JOIN orders o ON od.order_id = o.id
                WHERE od.product_id=" . intval($id) . " AND o.status='da_giao'";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi thống kê doanh thu sản phẩm: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_assoc($result)['doanh_thu'];
    }
}
?>
