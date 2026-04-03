<?php
class Funcionario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nome, $login, $senha) {
        $sql = "INSERT INTO funcionario (nome, login, senha) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nome, $login, $senha]);
    }

    public function read() {
        return $this->conn->query("SELECT * FROM funcionario");
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM funcionario WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>