<?php
class ContentsModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function layTatCa() {
        $sql = "SELECT * FROM contents ORDER BY created_at DESC";
        $result = $this->conn->query($sql);

        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
    public function them($title, $body, $type) {
        $stmt = $this->conn->prepare("INSERT INTO contents (title, body, type, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $title, $body, $type);
        return $stmt->execute();
    }

    public function xoa($id) {
        $stmt = $this->conn->prepare("DELETE FROM contents WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function capNhat($id, $title, $body, $type) {
        $stmt = $this->conn->prepare("UPDATE contents SET title = ?, body = ?, type = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $body, $type, $id);
        return $stmt->execute();
    }
}
?>
