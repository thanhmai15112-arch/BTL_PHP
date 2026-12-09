<?php
class NguoiDungModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function dangKy($username, $email, $password, $role = 'customer', $fullname = '', $phone = '', $address = '') {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $sql = "INSERT INTO users (username, email, password, role, fullname, phone, address)
                VALUES ('" . mysqli_real_escape_string($this->conn, $username) . "',
                        '" . mysqli_real_escape_string($this->conn, $email) . "',
                        '" . mysqli_real_escape_string($this->conn, $passwordHash) . "',
                        '" . mysqli_real_escape_string($this->conn, $role) . "',
                        '" . mysqli_real_escape_string($this->conn, $fullname) . "',
                        '" . mysqli_real_escape_string($this->conn, $phone) . "',
                        '" . mysqli_real_escape_string($this->conn, $address) . "')";

        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi đăng ký: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function dangNhap($username, $password) {
        $sql = "SELECT * FROM users WHERE username='" . mysqli_real_escape_string($this->conn, $username) . "'";
        $result = mysqli_query($this->conn, $sql);

        if ($result === false) {
            die("Lỗi đăng nhập: " . mysqli_error($this->conn));
        }

        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function layTatCa() {
        $sql = "SELECT * FROM users";
        $result = mysqli_query($this->conn, $sql);

        if ($result === false) {
            die("Lỗi lấy danh sách người dùng: " . mysqli_error($this->conn));
        }

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function layTheoId($id) {
        $sql = "SELECT * FROM users WHERE id=" . intval($id);
        $result = mysqli_query($this->conn, $sql);

        if ($result === false) {
            die("Lỗi lấy người dùng theo ID: " . mysqli_error($this->conn));
        }

        return mysqli_fetch_assoc($result);
    }

    public function xoa($id) {
        $sql = "DELETE FROM users WHERE id=" . intval($id);
        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi xóa người dùng: " . mysqli_error($this->conn));
        }
        return true;
    }

    public function sua($id, $username, $email, $role, $fullname = '', $phone = '', $address = '') {
        $sql = "UPDATE users SET 
                username='" . mysqli_real_escape_string($this->conn, $username) . "',
                email='" . mysqli_real_escape_string($this->conn, $email) . "',
                role='" . mysqli_real_escape_string($this->conn, $role) . "',
                fullname='" . mysqli_real_escape_string($this->conn, $fullname) . "',
                phone='" . mysqli_real_escape_string($this->conn, $phone) . "',
                address='" . mysqli_real_escape_string($this->conn, $address) . "'
                WHERE id=" . intval($id);

        if (!mysqli_query($this->conn, $sql)) {
            die("Lỗi sửa người dùng: " . mysqli_error($this->conn));
        }
        return true;
    }
}
?>
