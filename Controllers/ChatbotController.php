<?php
require_once "Models/SanPhamModel.php";
require_once "Models/DoanhThuModel.php";

class ChatbotController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function tuVan() {
        $question = trim($_POST['question'] ?? '');
        $role     = $_SESSION['role'] ?? 'guest';

        $sanPhamModel  = new SanPhamModel($this->conn);
        $doanhThuModel = new DoanhThuModel($this->conn);

        $products = [];
        $message  = "Xin chào 👋, bạn muốn tìm sản phẩm gì?";

        if ($role === 'admin') {
            $message = $this->xuLyAdmin($question, $doanhThuModel);
        } else {
            $message = $this->xuLyGuest($question, $sanPhamModel, $products);
        }

        // Sau khi xử lý xong, hiển thị View ngay tại đây
        ?>
        <div class="chatbox">
            <h2>Tư vấn sản phẩm AI</h2>
            <div class="conversation">
                <p><strong>Bot:</strong> <?= htmlspecialchars($message) ?></p>
                <?php if (!empty($products)): ?>
                    <h3>AI gợi ý:</h3>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" width="120">
                            <div class="info">
                                <strong><?= htmlspecialchars($product['title']) ?></strong><br>
                                Giá: <?= $product['price'] !== null ? htmlspecialchars($product['price']) . " VNĐ" : "Chưa có giá" ?><br>
                                <a href="<?= htmlspecialchars($product['link']) ?>">Xem chi tiết</a> |
                                <a href="<?= htmlspecialchars($product['add_to_cart']) ?>">➕ Thêm vào giỏ hàng</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form method="post">
                <input type="text" name="question" placeholder="Nhập câu hỏi..." required>
                <button type="submit">Gửi</button>
            </form>
        </div>
        <?php
    }

    private function xuLyAdmin($question, $doanhThuModel) {
        if (stripos($question, 'thống kê') !== false) {
            $tong_doanh_thu = $doanhThuModel->tongDoanhThuThucTe();
            return "📊 Thống kê: Tổng doanh thu thực tế hiện tại là " . number_format($tong_doanh_thu) . " đ.";
        } elseif (stripos($question, 'xuất') !== false) {
            return "📂 Đã tạo file báo cáo sản phẩm. Bạn có thể tải về tại: Main.php?controller=baocao&action=xuat";
        } elseif (stripos($question, 'in') !== false) {
            return "🖨️ Đã gửi lệnh in báo cáo tồn kho.";
        }
        return "Xin lỗi, mình chỉ hỗ trợ thống kê, xuất và in báo cáo cho admin.";
    }

    private function xuLyGuest($question, $sanPhamModel, &$products) {
        if (empty($question)) {
            return "Xin chào 👋, bạn muốn tìm sản phẩm gì?";
        }

        preg_match('/(\d[\d\.]*)/', $question, $matches);
        $giaNhap = isset($matches[1]) ? (int)str_replace('.', '', $matches[1]) : null;

        if ($giaNhap !== null) {
            $danh_sach_san_pham = $sanPhamModel->timKiemTheoGia($giaNhap);
            if (!empty($danh_sach_san_pham)) {
                foreach ($danh_sach_san_pham as $sp) {
                    $this->themSanPham($products, $sp);
                }
                return "Mình tìm thấy sản phẩm có giá khoảng " . number_format($giaNhap) . " đ.";
            }
            return "Không tìm thấy sản phẩm nào có giá " . number_format($giaNhap) . " đ.";
        }

        $danh_sach_san_pham = $sanPhamModel->timKiem($question);
        if (!empty($danh_sach_san_pham)) {
            foreach ($danh_sach_san_pham as $sp) {
                $this->themSanPham($products, $sp);
            }
            return "Mình tìm thấy vài sản phẩm phù hợp với yêu cầu của bạn.";
        }

        return "Xin lỗi, hiện tại mình chưa tìm thấy sản phẩm phù hợp. Bạn có thể thử tìm với từ khóa khác.";
    }

    private function themSanPham(&$products, $sp) {
        $id    = $sp['id'] ?? 0;
        $name  = $sp['name'] ?? 'Sản phẩm không rõ tên';
        $price = isset($sp['price']) ? (int)$sp['price'] : 0;
        $image = $sp['image'] ?? 'public/images/no-image.png';

        $products[] = [
            "id"    => $id,
            "title" => $name,
            "price" => $price > 0 ? number_format($price) : null,
            "image" => $image,
            "link"  => "Main.php?controller=sanpham&action=chitiet&id=" . $id,
            "add_to_cart" => "Main.php?controller=cart&action=add&id=" . $id
        ];
    }
}

// Khởi tạo và chạy chatbot ngay trong file
$conn = new mysqli("localhost", "root", "", "ten_database");
$chatbot = new ChatbotController($conn);
$chatbot->tuVan();
?>
