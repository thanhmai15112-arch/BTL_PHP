<?php
require_once "Models/SanPhamModel.php";

class TrangChuController {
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

        $san_pham_noi_bat = array_slice($danh_sach_san_pham, 0, 5);

        include "Views/TrangChuView.php";
    }

    public function luuVoucher() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if (!isset($_SESSION['vouchers'])) {
                $_SESSION['vouchers'] = [];
            }
            $_SESSION['vouchers'][] = $id;
            $_SESSION['message'] = "Voucher $id đã được lưu!";
        }
        header("Location: Main.php?controller=trangchu&action=hienthi");
        exit;
    }
}
?>
