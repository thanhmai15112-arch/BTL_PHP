<?php
require_once "Models/DonHangModel.php";

class ThanhToanController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();  
        }
    }

    private function tinhTongTien($gio_hang) {
        $subtotal = 0;
        foreach ($gio_hang as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $vat = $subtotal * 0.1;
        $total = $subtotal + $vat;

        if (!empty($_SESSION['vouchers'])) {
            foreach ($_SESSION['vouchers'] as $voucher) {
                if ($voucher == 50 && $subtotal >= 500000) {
                    $total -= 50000;
                    $_SESSION['voucher_message'] = "Áp dụng voucher 50K thành công!";
                }
                if ($voucher == 10) {
                    $total = round($total * 0.9);
                    $_SESSION['voucher_message'] = "Áp dụng voucher giảm 10% thành công!";
                }
            }
        }

        $_SESSION['tong_tien'] = $total;

        return [
            'subtotal' => $subtotal,
            'vat' => $vat,
            'total' => $total
        ];
    }

    public function hienthi() {
        $gio_hang = $_SESSION['gio_hang'] ?? [];
        $tong_tien_data = $this->tinhTongTien($gio_hang); 
        include "Views/ThanhToanView.php";
    }

    public function xu_ly() {
        if (!isset($_SESSION['user_id'])) {
            echo "Bạn cần đăng nhập để thanh toán!";
            include "Views/DangNhapView.php";
            return;
        }

        $user_id = $_SESSION['user_id'];
        $gio_hang = $_SESSION['gio_hang'] ?? [];

        if (empty($gio_hang)) {
            echo "Giỏ hàng trống, không thể thanh toán!";
            return;
        }

        $tong_tien = $_SESSION['tong_tien'] ?? 0;

        $ho_ten = $_POST['ho_ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $so_dt = $_POST['so_dt'] ?? '';
        $dia_chi = $_POST['dia_chi'] ?? '';
        $phuong_thuc = $_POST['phuong_thuc'] ?? 'COD';

        $donHangModel = new DonHangModel($this->conn);

        $order_id = $donHangModel->taoDonHang($user_id, $tong_tien, 'dang_xu_ly');

        $donHangModel->themChiTietDonHang($order_id, $ho_ten, $email, $so_dt, $dia_chi, $phuong_thuc);

        foreach ($gio_hang as $item) {
            $donHangModel->themSanPham($order_id, $item['id'], $item['quantity'], $item['price']);
        }

        $_SESSION['gio_hang'] = [];
        $_SESSION['order_id'] = $order_id;
        unset($_SESSION['vouchers']);
        unset($_SESSION['voucher_message']);
        unset($_SESSION['tong_tien']);

        header("Location: Main.php?controller=donhang&action=chitiet&id=" . $order_id);
        exit;
    }
}
?>
