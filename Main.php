<?php
require_once "CSDL/Database.php";  

$controller = $_GET['controller'] ?? 'trangchu';
$action     = $_GET['action'] ?? 'hienthi';

$ctrl = null;

switch ($controller) {
    case 'sanpham':
        require_once "Controllers/SanPhamController.php";
        $ctrl = new SanPhamController($conn);
        break;

    case 'giohang':
        require_once "Controllers/GioHangController.php";
        $ctrl = new GioHangController($conn);
        break;

    case 'thanhtoan':
        require_once "Controllers/ThanhToanController.php";
        $ctrl = new ThanhToanController($conn);
        break;

    case 'donhang':   
        require_once "Controllers/DonHangController.php";
        $ctrl = new DonHangController($conn);
        break;

    case 'nguoidung':
        require_once "Controllers/NguoiDungController.php";
        $ctrl = new NguoiDungController($conn);
        break;

    case 'quantri':
        require_once "Controllers/QuanTriController.php";
        $ctrl = new QuanTriController($conn);

        if ($action === 'xem_donhang') {
            $id = $_GET['id'] ?? null;
            $ctrl->xem_donhang($id);
            exit;
        }

        if ($action === 'capnhat_donhang') {
            $id = $_GET['id'] ?? null;
            $ctrl->capnhat_donhang($id);
            exit;
        }

        if ($action === 'an_hien_sanpham') {
            $id = $_GET['id'] ?? null;
            $visible = $_GET['visible'] ?? 1;
            $ctrl->an_hien_sanpham($id, $visible);
            exit;
        }

        if ($action === 'xoa_sanpham') {
            $id = $_GET['id'] ?? null;
            $ctrl->xoa_sanpham($id);
            exit;
        }

        if ($action === 'sua_sanpham') {
            $id = $_GET['id'] ?? null;
            $ctrl->sua_sanpham($id);
            exit;
        }

        if ($action === 'sua_nguoidung') {
            $id = $_GET['id'] ?? null;
            $ctrl->sua_nguoidung($id);
            exit;
        }

        if ($action === 'xoa_nguoidung') {
            $id = $_GET['id'] ?? null;
            $ctrl->xoa_nguoidung($id);
            exit;
        }
        break;

    case 'trangchu':
        require_once "Controllers/TrangChuController.php";
        $ctrl = new TrangChuController($conn);
        break;

    case 'lienhe':
        require_once "Controllers/LienHeController.php";
        $ctrl = new LienHeController($conn);
        break;

    case 'gioithieu':
        require_once "Controllers/GioiThieuController.php";
        $ctrl = new GioiThieuController($conn);
        break;

    case 'chatbot':  
        require_once "Controllers/ChatbotController.php";
        $ctrl = new ChatbotController($conn);
        break;

    default:
        die("Controller không tồn tại!");
}

if ($ctrl && method_exists($ctrl, $action)) {
    $ctrl->$action();
} else {
    die("Action không tồn tại!");
}
