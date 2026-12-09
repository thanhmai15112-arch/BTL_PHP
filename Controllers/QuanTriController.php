<?php
require_once "Models/SanPhamModel.php";
require_once "Models/DonHangModel.php";
require_once "Models/NguoiDungModel.php";
require_once "Models/DoanhThuModel.php"; 

class QuanTriController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function kiemTraQuyen() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Bạn không có quyền truy cập!");
        }
    }

   public function hienthi() {
    $this->kiemTraQuyen();
    $sanPhamModel = new SanPhamModel($this->conn);
    $donHangModel = new DonHangModel($this->conn);
    $nguoiDungModel = new NguoiDungModel($this->conn);
    $doanhThuModel = new DoanhThuModel($this->conn);

    $danh_sach_san_pham = $sanPhamModel->layTatCa();
    $danh_sach_don_hang = $donHangModel->layTatCa();
    $danh_sach_nguoi_dung = $nguoiDungModel->layTatCa();

    $tong_doanh_thu_thuc_te = $doanhThuModel->tongDoanhThuThucTe();
    $tong_doanh_thu_du_kien = $doanhThuModel->tongDoanhThuDuKien();

    $action = 'hienthi';

    include "Views/QuanTriView.php";
}


   public function sanpham() {
    $this->kiemTraQuyen();
    $sanPhamModel = new SanPhamModel($this->conn);
    $danh_sach_san_pham = $sanPhamModel->layTatCa();
    include "Views/QuanTriView.php";
}

public function them_sanpham() {
    $this->kiemTraQuyen();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image = $_POST['image'];
        $category_id = $_POST['category_id'];
        $stock = $_POST['stock'] ?? 0;
        $type = $_POST['type'] ?? 'new';   
        $visible = $_POST['visible'] ?? 1; 

        $sanPhamModel = new SanPhamModel($this->conn);
        $sanPhamModel->them($name, $description, $price, $image, $category_id, $visible, $stock, $type);

        header("Location: Main.php?controller=quantri&action=sanpham");
        exit;
    } else {
        include "Views/ThemSanPhamView.php";
    }
}

public function sua_sanpham($id = null) {
    $this->kiemTraQuyen();
    if ($id === null) { echo "Thiếu ID sản phẩm!"; return; }

    $sanPhamModel = new SanPhamModel($this->conn);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image = $_POST['image'];
        $category_id = $_POST['category_id'];
        $stock = $_POST['stock'] ?? null;
        $type = $_POST['type'] ?? 'new';   
        $visible = $_POST['visible'] ?? 1; 

        $sanPhamModel->sua($id, $name, $description, $price, $image, $category_id, $visible, $stock, $type);
        header("Location: Main.php?controller=quantri&action=sanpham");
        exit;
    } else {
        $san_pham = $sanPhamModel->layTheoId($id);
        include "Views/SuaSanPhamView.php";
    }
}


public function xoa_sanpham($id = null) {
    $this->kiemTraQuyen();
    if ($id === null) { echo "Thiếu ID sản phẩm!"; return; }
    $sanPhamModel = new SanPhamModel($this->conn);
    $sanPhamModel->xoa($id);
    header("Location: Main.php?controller=quantri&action=sanpham");
    exit;
}

public function an_hien_sanpham($id = null, $visible = 1) {
    $this->kiemTraQuyen();
    if ($id === null) { echo "Thiếu ID sản phẩm!"; return; }
    $sanPhamModel = new SanPhamModel($this->conn);
    $sanPhamModel->capNhatTrangThai($id, $visible);
    header("Location: Main.php?controller=quantri&action=sanpham");
    exit;
}
    public function tonkho() {
        $this->kiemTraQuyen();
        $sanPhamModel = new SanPhamModel($this->conn);
        $danh_sach_san_pham = $sanPhamModel->layTatCa();
        include "Views/TonKhoView.php";
    }

    public function capnhat_tonkho() {
        $this->kiemTraQuyen();
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM products WHERE id=$id";
            $result = mysqli_query($this->conn, $sql);
            $san_pham = mysqli_fetch_assoc($result);

            include "Views/CapNhatTonKhoView.php";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id']);
            $so_luong = intval($_POST['so_luong']);

            $sql = "SELECT stock FROM products WHERE id=$id";
            $result = mysqli_query($this->conn, $sql);
            $sp = mysqli_fetch_assoc($result);

            $new_stock = $sp['stock'] + $so_luong;
            $update_sql = "UPDATE products SET stock=$new_stock WHERE id=$id";
            mysqli_query($this->conn, $update_sql);

            header("Location: Main.php?controller=quantri&action=tonkho");
            exit;
        }
    }

    public function donhang() {
        $this->kiemTraQuyen();
        $donHangModel = new DonHangModel($this->conn);
        $danh_sach_don_hang = $donHangModel->layTatCa();
        include "Views/QuanTriView.php";
    }

    public function xem_donhang($id = null) {
        $this->kiemTraQuyen();
        if ($id === null) { echo "Thiếu ID đơn hàng!"; return; }

        $donHangModel = new DonHangModel($this->conn);
        $donhang = $donHangModel->layDonHangTheoId($id);
        $san_pham = $donHangModel->chiTiet($id);
        $donhang['san_pham'] = $san_pham;

        include "Views/XemDonHangView.php";
    }

    public function capnhat_donhang($id = null) {
    $this->kiemTraQuyen();
    if ($id === null) { echo "Thiếu ID đơn hàng!"; return; }

    $donHangModel = new DonHangModel($this->conn);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = $_POST['status'];
        $donHangModel->capNhatTrangThai($id, $status);

        if ($status === 'da_giao') {
           
            $doanhThuModel = new DoanhThuModel($this->conn);
            $tong_doanh_thu = $doanhThuModel->tongDoanhThu();
           
            $_SESSION['tong_doanh_thu'] = $tong_doanh_thu;
        }

        header("Location: Main.php?controller=quantri&action=donhang");
        exit;
    } else {
        $chi_tiet = $donHangModel->layDonHangTheoId($id);
        include "Views/CapNhatDonHangView.php";
    }
}

    public function nguoidung() {
    $this->kiemTraQuyen();
    $nguoiDungModel = new NguoiDungModel($this->conn);
    $danh_sach_nguoi_dung = $nguoiDungModel->layTatCa();
    include "Views/QuanTriView.php";
}

public function sua_nguoidung($id = null) {
    $this->kiemTraQuyen();

    if ($id === null && isset($_GET['id'])) {
        $id = intval($_GET['id']);
    }

    if ($id === null) { 
        echo "Thiếu ID người dùng!"; 
        return; 
    }

    $nguoiDungModel = new NguoiDungModel($this->conn);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $role = $_POST['role'];

        $nguoiDungModel->sua($id, $username, $email, $role);
        header("Location: Main.php?controller=quantri&action=nguoidung");
        exit;
    } else {
        $nd = $nguoiDungModel->layTheoId($id);
        include "Views/SuaNguoiDungView.php";
    }
}

public function xoa_nguoidung($id = null) {
    $this->kiemTraQuyen();

    if ($id === null && isset($_GET['id'])) {
        $id = intval($_GET['id']);
    }

    if ($id === null) { 
        echo "Thiếu ID người dùng!"; 
        return; 
    }

    $nguoiDungModel = new NguoiDungModel($this->conn);
    $nguoiDungModel->xoa($id);

    header("Location: Main.php?controller=quantri&action=nguoidung");
    exit;
}

   public function doanhthu() {
    $this->kiemTraQuyen();

    $doanhThuModel = new DoanhThuModel($this->conn);
    $donhangModel  = new DonHangModel($this->conn);

    $tong_doanh_thu_thuc_te = $doanhThuModel->tongDoanhThuThucTe();
    $tong_doanh_thu_du_kien = $doanhThuModel->tongDoanhThuDuKien();

    $nam_hien_tai   = date('Y');
    $doanh_thu_nam  = $doanhThuModel->doanhThuTheoNam($nam_hien_tai);

    $san_pham_thuc_te = $doanhThuModel->tongSanPhamBanThucTe($nam_hien_tai);
    $san_pham_du_kien = $doanhThuModel->tongSanPhamBanDuKien($nam_hien_tai);

    $bao_cao_quy = [
        'Tháng 10' => [
            'thuc_te' => $doanhThuModel->doanhThuTheoThang(10, $nam_hien_tai),
            'du_kien' => 36000000
        ],
        'Tháng 11' => [
            'thuc_te' => $doanhThuModel->doanhThuTheoThang(11, $nam_hien_tai),
            'du_kien' => 36000000
        ],
        'Tháng 12' => [
            'thuc_te' => $doanhThuModel->doanhThuTheoThang(12, $nam_hien_tai),
            'du_kien' => 36000000
        ],
    ];

    $doanh_thu_theo_thang_nam = $doanhThuModel->doanhThuTheoThangTrongNam($nam_hien_tai);

    $tong_don_hang = $donhangModel->demTongDonHang();

    include "Views/DoanhThuView.php";
}

}
?>
