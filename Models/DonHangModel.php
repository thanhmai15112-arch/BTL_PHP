<?php
class DonHangModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function taoDonHang($user_id, $total, $status='dang_xu_ly') {
        $sql = "INSERT INTO orders (user_id, total, status, created_at) 
                VALUES ('$user_id', '$total', '$status', NOW())";
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi tạo đơn hàng: " . mysqli_error($this->conn));
        }
        return mysqli_insert_id($this->conn);
    }

    public function themSanPham($order_id, $product_id, $quantity, $price) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                VALUES ('$order_id', '$product_id', '$quantity', '$price')";
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi thêm sản phẩm vào đơn hàng: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function themChiTietDonHang($order_id, $ho_ten, $email, $so_dt, $dia_chi, $phuong_thuc) {
        $sql = "INSERT INTO order_details (order_id, ho_ten, email, so_dt, dia_chi, phuong_thuc)
                VALUES ('$order_id', '$ho_ten', '$email', '$so_dt', '$dia_chi', '$phuong_thuc')";
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi thêm chi tiết đơn hàng: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function layTatCa() {
        $sql = "SELECT * FROM orders ORDER BY created_at DESC";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy danh sách đơn hàng: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function chiTiet($order_id) {
        $sql = "SELECT p.name, p.image, oi.quantity, oi.price
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = " . intval($order_id);
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy chi tiết đơn hàng: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function capNhatTrangThai($order_id, $status) {
        $sql = "UPDATE orders SET status='$status' WHERE id=" . intval($order_id);
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi cập nhật trạng thái đơn hàng: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function layDonHangTheoId($order_id) {
        $sql = "SELECT o.*, d.ho_ten, d.email, d.so_dt, d.dia_chi, d.phuong_thuc
                FROM orders o
                LEFT JOIN order_details d ON o.id = d.order_id
                WHERE o.id=" . intval($order_id);
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy đơn hàng theo ID: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_assoc($result);
    }

    public function layDonHangTheoUser($user_id) {
        $sql = "SELECT * FROM orders WHERE user_id=" . intval($user_id) . " ORDER BY created_at DESC";
        $result = mysqli_query($this->conn, $sql);
        if ($result === false) {
            die("Lỗi lấy đơn hàng theo user: " . mysqli_error($this->conn));
        }
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
   public function demTongDonHang() {
    $sql = "SELECT COUNT(*) as tong FROM orders";
    $result = $this->conn->query($sql);
    if (!$result) {
        die("Lỗi SQL: " . $this->conn->error);
    }
    $row = $result->fetch_assoc();
    return $row['tong'];
}

public function thongKeTrangThai() {
    $sql = "SELECT status, COUNT(*) as so_luong FROM orders GROUP BY status";
    $result = $this->conn->query($sql);
    if (!$result) {
        die("Lỗi SQL: " . $this->conn->error);
    }
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['status']] = $row['so_luong'];
    }
    return $data;
}
}
?>
