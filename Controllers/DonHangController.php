<?php
require_once "Models/DonHangModel.php";
require_once "Models/DoanhThuModel.php";

class DonHangController {
    private $model;
    private $doanhThuModel;

    public function __construct($conn) {
        $this->model = new DonHangModel($conn);
        $this->doanhThuModel = new DoanhThuModel($conn);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();    
        }
    }

    // Hiển thị danh sách đơn hàng
    public function danhsach() {
        $danh_sach_don_hang = $this->model->layTatCa(); 
        include "Views/QuanTriView.php"; 
    }

    // Xem chi tiết đơn hàng theo ID
    public function xem_donhang() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $don_hang = $this->model->layDonHangTheoId($id); 
            $chi_tiet = $this->model->chiTiet($id);          

            $donhang = $don_hang;
            $donhang['san_pham'] = $chi_tiet;

            include "Views/ChiTietDonHangView.php";
        } else {
            echo "Không tìm thấy đơn hàng!";
        }
    }

    // Xem chi tiết đơn hàng từ session
    public function chitiet() {
        if (!isset($_SESSION['order_id'])) {
            echo "Không tìm thấy đơn hàng!";
            return;
        }

        $order_id = $_SESSION['order_id'];

        $don_hang = $this->model->layDonHangTheoId($order_id);
        $chi_tiet = $this->model->chiTiet($order_id);

        $donhang = $don_hang;
        $donhang['san_pham'] = $chi_tiet;

        include "Views/ChiTietDonHangView.php";
    }

    // Cập nhật trạng thái đơn hàng và doanh thu
    public function capnhat_donhang() {
        $id = $_GET['id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            $status = $_POST['status'];
            $this->model->capNhatTrangThai($id, $status);

            // Nếu đơn hàng đã giao thì cập nhật doanh thu
            if ($status === 'da_giao') {
                $don_hang = $this->model->layDonHangTheoId($id);
                $tong_tien = $don_hang['total'] ?? 0;

                // Cập nhật doanh thu thực tế
                $this->doanhThuModel->capNhatDoanhThuThucTe($tong_tien);

                // Cập nhật số lượng sản phẩm đã bán
                $chi_tiet = $this->model->chiTiet($id);
                foreach ($chi_tiet as $sp) {
                    $this->doanhThuModel->capNhatSanPhamBanThucTe($sp['product_id'], $sp['quantity']);
                }
            }

            header("Location: Main.php?controller=donhang&action=danhsach");
            exit;
        } else {
            $don_hang = $this->model->layDonHangTheoId($id);
            include "Views/CapNhatDonHangView.php";
        }
    }

    // Hiển thị trạng thái đơn hàng của người dùng
    public function trangthai() {
        if (!isset($_SESSION['user_id'])) {
            echo "Bạn cần đăng nhập để xem trạng thái đơn hàng!";
            return;
        }

        $user_id = $_SESSION['user_id'];
        $don_hang_cua_toi = $this->model->layDonHangTheoUser($user_id);

        include "Views/DonHangTrangThaiView.php";
    }
}
?>
