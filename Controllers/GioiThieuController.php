<?php
require_once "Models/ContentsModel.php"; 

class GioiThieuController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function hienthi() {
        $contentsModel = new ContentsModel($this->conn);
        $danh_sach_bai_viet = $contentsModel->layTatCa();

        $role = $_SESSION['role'] ?? 'guest';

        include "Views/GioiThieuView.php";
    }

    public function dangbai() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền đăng bài!");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['tieu_de'] ?? '';
            $body  = $_POST['noi_dung'] ?? '';
            $type  = $_POST['type'] ?? 'bai_viet';

            if (!empty($title) && !empty($type)) {
                $contentsModel = new ContentsModel($this->conn);
                $contentsModel->them($title, $body, $type);

                header("Location: Main.php?controller=gioithieu&action=hienthi");
                exit;
            } else {
                echo "Thiếu tiêu đề hoặc loại nội dung!";
            }
        } else {
            include "Views/DangBaiView.php";
        }
    }

    public function xoa($id = null) {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền xóa bài!");
        }

        if ($id === null && isset($_GET['id'])) {
            $id = intval($_GET['id']);
        }

        if ($id === null) {
            echo "Thiếu ID nội dung!";
            return;
        }

        $contentsModel = new ContentsModel($this->conn);
        $contentsModel->xoa($id);

        header("Location: Main.php?controller=gioithieu&action=hienthi");
        exit;
    }
}
?>
