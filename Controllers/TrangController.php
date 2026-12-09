<?php
class TrangController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function lienhe() {
        include "Views/LienHeView.php";
    }

    public function gioithieu() {
        include "Views/GioiThieuView.php";
    }
}
?>
