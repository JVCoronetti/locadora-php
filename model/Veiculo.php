<?php
class Veiculo {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($modelo, $marca, $ano, $status) {
        $sql = "INSERT INTO veiculo (modelo, marca, ano, status) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$modelo, $marca, $ano, $status]);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM veiculo");
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM veiculo WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>