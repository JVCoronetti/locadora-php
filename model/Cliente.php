<?php
class Cliente {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nome, $cpf, $telefone) {
        $sql = "INSERT INTO cliente (nome, cpf, telefone) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nome, $cpf, $telefone]);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM cliente");
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM cliente WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
