<?php
class Database {
    private $host = "localhost";
    private $db_name = "locadora";
    private $username = "root";
    private $password = "";

    public function connect() {
        try {
            $conn = new PDO(
                "mysql:host={$this->host};port=3307;dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            return $conn;
        } catch (PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
}
?>
