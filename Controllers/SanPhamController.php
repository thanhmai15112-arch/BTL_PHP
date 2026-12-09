<?php
require_once "Models/SanPhamModel.php";

class SanPhamController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function hienthi() {
        $sanPhamModel = new SanPhamModel($this->conn);
        $danh_sach_san_pham = $sanPhamModel->laySanPhamHienThi();
        include "Views/SanPhamView.php";
    }

    public function chitiet() {
        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm!");
        }
        $id = intval($_GET['id']);

        $sanPhamModel = new SanPhamModel($this->conn);
        $san_pham = $sanPhamModel->layTheoId($id);

        if (!$san_pham || $san_pham['visible'] == 0) {
            die("Sản phẩm này hiện không khả dụng!");
        }

        include "Views/ChiTietSanPhamView.php";
    }

    public function them() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền thêm sản phẩm!");
        }

        $sanPhamModel = new SanPhamModel($this->conn);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $image = $_POST['image'];
            $category_id = $_POST['category_id'];
            $stock = $_POST['stock'] ?? 0;

            $sanPhamModel->them($name, $description, $price, $image, $category_id, 1, $stock);
            header("Location: Main.php?controller=sanpham&action=hienthi");
            exit;
        } else {
            include "Views/ThemSanPhamView.php";
        }
    }

    public function sua() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền sửa sản phẩm!");
        }

        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm!");
        }
        $id = intval($_GET['id']);

        $sanPhamModel = new SanPhamModel($this->conn);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $image = $_POST['image'];
            $category_id = $_POST['category_id'];
            $visible = $_POST['visible'] ?? 1;
            $stock = $_POST['stock'] ?? null;

            $sanPhamModel->sua($id, $name, $description, $price, $image, $category_id, $visible, $stock);
            header("Location: Main.php?controller=sanpham&action=hienthi");
            exit;
        } else {
            $san_pham = $sanPhamModel->layTheoId($id);
            include "Views/SuaSanPhamView.php";
        }
    }

    public function xoa() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền xóa sản phẩm!");
        }

        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm!");
        }
        $id = intval($_GET['id']);

        $sanPhamModel = new SanPhamModel($this->conn);
        $sanPhamModel->xoa($id);
        header("Location: Main.php?controller=sanpham&action=hienthi");
        exit;
    }

    public function timkiem() {
        $keyword = $_GET['keyword'] ?? '';
        $sanPhamModel = new SanPhamModel($this->conn);
        $danh_sach_san_pham = $sanPhamModel->timKiem($keyword);
        include "Views/SanPhamView.php";
    }

    public function locTheoDanhMuc() {
        $category_id = $_GET['danh_muc'] ?? null;
        $sanPhamModel = new SanPhamModel($this->conn);

        if ($category_id && $category_id !== '') {
            $danh_sach_san_pham = $sanPhamModel->layTheoDanhMuc($category_id);
        } else {
            $danh_sach_san_pham = $sanPhamModel->laySanPhamHienThi();
        }

        include "Views/SanPhamView.php";
    }
}
?>
