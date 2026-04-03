<?php
class Pagamento {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($id_aluguel, $valor, $status) {
        $sql = "INSERT INTO pagamento (id_aluguel, valor, status) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_aluguel, $valor, $status]);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM pagamento");
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pagamento WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>