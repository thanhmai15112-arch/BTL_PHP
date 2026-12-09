<?php
class LienHeController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function hienthi() {
        include "Views/LienHeView.php";
    }

    public function gui_lien_he() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name    = $_POST['name'] ?? '';
            $email   = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';

            $sql = "INSERT INTO lienhe (name, email, message) VALUES (
                        '" . mysqli_real_escape_string($this->conn, $name) . "',
                        '" . mysqli_real_escape_string($this->conn, $email) . "',
                        '" . mysqli_real_escape_string($this->conn, $message) . "'
                    )";
            mysqli_query($this->conn, $sql);

            $success = "Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm.";
            include "Views/LienHeView.php";
        } else {
            header("Location: Main.php?controller=lienhe&action=hienthi");
            exit;
        }
    }
}
?>
