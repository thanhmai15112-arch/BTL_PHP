<?php
require_once "Models/SanPhamModel.php";

class GioHangController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['gio_hang'])) {
            $_SESSION['gio_hang'] = [];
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
        $gio_hang = $_SESSION['gio_hang'];
        $tong_tien_data = $this->tinhTongTien($gio_hang);

        include "Views/GioHangView.php";
    }

    public function them() {
        if (!isset($_GET['id'])) {
            die("Thiếu ID sản phẩm!");
        }
        $id = intval($_GET['id']);

        $sanPhamModel = new SanPhamModel($this->conn);
        $sp = $sanPhamModel->layTheoId($id);

        if ($sp) {
            if (isset($_SESSION['gio_hang'][$id])) {
                $_SESSION['gio_hang'][$id]['quantity'] += 1;
            } else {
                $_SESSION['gio_hang'][$id] = [
                    'id' => $sp['id'],
                    'name' => $sp['name'],
                    'image' => $sp['image'],   
                    'price' => $sp['price'],
                    'quantity' => 1
                ];
            }
        }

        header("Location: Main.php?controller=giohang&action=hienthi");
        exit;
    }

    public function xoa() {
        if (isset($_GET['id']) && isset($_SESSION['gio_hang'][$_GET['id']])) {
            unset($_SESSION['gio_hang'][$_GET['id']]);
        }
        header("Location: Main.php?controller=giohang&action=hienthi");
        exit;
    }

    public function capnhat() {
        if (isset($_GET['id']) && isset($_POST['quantity']) && $_POST['quantity'] > 0) {
            $_SESSION['gio_hang'][$_GET['id']]['quantity'] = (int)$_POST['quantity'];
        }
        header("Location: Main.php?controller=giohang&action=hienthi");
        exit;
    }

    public function xoa_tatca() {
        $_SESSION['gio_hang'] = [];
        header("Location: Main.php?controller=giohang&action=hienthi");
        exit;
    }

    public function khuyenmai() {
        if (!empty($_POST['promo_code'])) {
            $code = trim($_POST['promo_code']);
            if (!isset($_SESSION['vouchers'])) {
                $_SESSION['vouchers'] = [];
            }
            $_SESSION['vouchers'][] = $code;
            $_SESSION['message'] = "Mã khuyến mãi $code đã được lưu!";
        }
        header("Location: Main.php?controller=giohang&action=hienthi");
        exit;
    }
}
?>
