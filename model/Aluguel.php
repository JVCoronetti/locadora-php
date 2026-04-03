<?php
class Aluguel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($id_cliente, $id_veiculo, $data_inicio, $data_fim) {
        $sql = "INSERT INTO aluguel (id_cliente, id_veiculo, data_inicio, data_fim) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id_cliente, $id_veiculo, $data_inicio, $data_fim]);
        $this->conn->prepare("UPDATE veiculo SET status='Alugado' WHERE id=?")
        ->execute([$id_veiculo]);
    }

    public function read() {
        $sql = "SELECT aluguel.*, cliente.nome as cliente_nome, veiculo.modelo as veiculo_modelo
        FROM aluguel
        JOIN cliente ON aluguel.id_cliente = cliente.id
        JOIN veiculo ON aluguel.id_veiculo = veiculo.id";
        return $this->conn->query($sql);

    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM aluguel WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>