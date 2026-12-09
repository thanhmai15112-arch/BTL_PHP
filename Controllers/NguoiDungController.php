<?php
require_once "Models/NguoiDungModel.php";

class NguoiDungController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function dang_nhap() {
        include "Views/DangNhapView.php";
    }

    public function xu_ly_dang_nhap() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $nguoiDungModel = new NguoiDungModel($this->conn);
            $user = $nguoiDungModel->dangNhap($username, $password);

            if ($user) {
                
                $_SESSION['user_id']   = $user['id']; 
                $_SESSION['username']  = $user['username'];
                $_SESSION['role']      = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: Main.php?controller=quantri&action=hienthi");
                } else {
                    header("Location: Main.php?controller=trangchu&action=hienthi");
                }
                exit;
            } else {
                $error = "Sai tên đăng nhập hoặc mật khẩu!";
                include "Views/DangNhapView.php";
            }
        } else {
            header("Location: Main.php?controller=nguoidung&action=dang_nhap");
            exit;
        }
    }

    public function dang_ky() {
        include "Views/DangKyView.php";
    }

    public function xu_ly_dang_ky() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_SESSION['reg_username'] ?? '';
            $email    = $_SESSION['reg_email'] ?? '';
            $password = $_SESSION['reg_password'] ?? '';

            $role     = $_POST['role'] ?? 'customer';
            $fullname = $_POST['fullname'] ?? '';
            $phone    = $_POST['phone'] ?? '';
            $address  = $_POST['address'] ?? '';

            $nguoiDungModel = new NguoiDungModel($this->conn);
            $nguoiDungModel->dangKy($username, $email, $password, $role, $fullname, $phone, $address);

            unset($_SESSION['reg_username'], $_SESSION['reg_email'], $_SESSION['reg_password']);

            $success = "Đăng ký thành công! Mời bạn đăng nhập.";
            include "Views/DangNhapView.php";
        } else {
            header("Location: Main.php?controller=nguoidung&action=dang_ky");
            exit;
        }
    }

    public function dang_xuat() {
        session_destroy();
        header("Location: Main.php?controller=trangchu&action=hienthi");
        exit;
    }
}
?>
