<?php
class DoanhThuModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Tổng doanh thu tất cả đơn hàng đã giao
    public function tongDoanhThu() {
        $sql = "SELECT SUM(total) AS doanh_thu 
                FROM orders 
                WHERE status='da_giao'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Tổng doanh thu thực tế (đã giao)
    public function tongDoanhThuThucTe() {
        $sql = "SELECT SUM(total) AS doanh_thu 
                FROM orders 
                WHERE status='da_giao'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Tổng doanh thu dự kiến (tất cả đơn hàng)
    public function tongDoanhThuDuKien() {
        $sql = "SELECT SUM(total) AS doanh_thu FROM orders";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Doanh thu theo ngày
    public function doanhThuTheoNgay($date) {
        $date = mysqli_real_escape_string($this->conn, $date);
        $sql = "SELECT SUM(total) AS doanh_thu 
                FROM orders 
                WHERE status='da_giao' AND DATE(created_at)='$date'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Doanh thu theo tháng
    public function doanhThuTheoThang($month, $year) {
        $sql = "SELECT SUM(total) AS doanh_thu 
                FROM orders 
                WHERE status='da_giao' 
                AND MONTH(created_at)=" . intval($month) . " 
                AND YEAR(created_at)=" . intval($year);
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Doanh thu theo năm
    public function doanhThuTheoNam($year) {
        $sql = "SELECT SUM(total) AS doanh_thu 
                FROM orders 
                WHERE status='da_giao' 
                AND YEAR(created_at)=" . intval($year);
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['doanh_thu'] ?? 0;
    }

    // Doanh thu theo sản phẩm
    public function doanhThuTheoSanPham() {
        $sql = "SELECT p.id, p.name, SUM(oi.quantity * oi.price) AS doanh_thu
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                JOIN orders o ON oi.order_id = o.id
                WHERE o.status='da_giao'
                GROUP BY p.id, p.name";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Doanh thu theo từng tháng trong năm
    public function doanhThuTheoThangTrongNam($year) {
        $doanh_thu = [];
        for ($m = 1; $m <= 12; $m++) {
            $sql = "SELECT SUM(total) AS doanh_thu 
                    FROM orders 
                    WHERE status='da_giao' 
                    AND MONTH(created_at)=$m 
                    AND YEAR(created_at)=" . intval($year);
            $result = mysqli_query($this->conn, $sql);
            $row = mysqli_fetch_assoc($result);
            $doanh_thu[] = $row['doanh_thu'] ?? 0;
        }
        return $doanh_thu;
    }

    // Tổng sản phẩm bán thực tế
    public function tongSanPhamBanThucTe($year) {
        $sql = "SELECT SUM(oi.quantity) AS tong_sp 
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE YEAR(o.created_at)=" . intval($year) . " 
                  AND o.status='da_giao'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['tong_sp'] ?? 0;
    }

    // Tổng sản phẩm bán dự kiến
    public function tongSanPhamBanDuKien($year) {
        $sql = "SELECT SUM(oi.quantity) AS tong_sp 
                FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE YEAR(o.created_at)=" . intval($year);
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['tong_sp'] ?? 0;
    }

    // Bổ sung: cập nhật doanh thu thực tế khi đơn hàng giao xong
    public function capNhatDoanhThuThucTe($so_tien) {
        // Có thể lưu vào bảng doanh_thu riêng hoặc log
        $sql = "UPDATE doanh_thu SET tong_thuc_te = tong_thuc_te + ? WHERE nam = YEAR(CURDATE())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("d", $so_tien);
        $stmt->execute();
    }

    // Bổ sung: cập nhật số lượng sản phẩm bán thực tế
    public function capNhatSanPhamBanThucTe($product_id, $quantity) {
        $sql = "UPDATE doanh_thu_san_pham 
                SET so_luong_thuc_te = so_luong_thuc_te + ? 
                WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $quantity, $product_id);
        $stmt->execute();
    }
}
?>
