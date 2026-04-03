<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    padding: 20px;
}

.menu a {
    margin: 5px;
    padding: 10px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #333;
    color: white;
}

td, th {
    padding: 10px;
    text-align: center;
}

button {
    background: #28a745;
    color: white;
    border: none;
    padding: 10px;
}
</style>

<?php
require_once '../config/database.php';

$db = (new Database())->connect();

// Contadores
$clientes = $db->query("SELECT COUNT(*) as total FROM cliente")->fetch()['total'];
$veiculos = $db->query("SELECT COUNT(*) as total FROM veiculo")->fetch()['total'];
$aluguels = $db->query("SELECT COUNT(*) as total FROM aluguel")->fetch()['total'];
$pagamentos = $db->query("SELECT COUNT(*) as total FROM pagamento")->fetch()['total'];
$veiculosDisponiveis = $db->query("SELECT COUNT(*) as total FROM veiculo WHERE status='Disponível'")->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Locadora</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        .menu {
            text-align: center;
            margin-bottom: 20px;
        }

        .menu a {
            margin: 10px;
            text-decoration: none;
            padding: 10px 15px;
            background: #333;
            color: white;
            border-radius: 5px;
        }

        .cards {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 20px;
            margin: 10px;
            width: 200px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin: 0;
            font-size: 40px;
            color: #28a745;
        }
    </style>
</head>
<body>

<h1>Locadora Top</h1>

<div class="menu">
    <a href="clientes.php">Clientes</a>
    <a href="veiculos.php">Veículos</a>
    <a href="alugueis.php">Aluguéis</a>
    <a href="pagamentos.php">Pagamentos</a>
    <a href="funcionarios.php">Funcionários</a>
</div>

<div class="cards">
    <div class="card">
        <h3>Clientes</h3>
        <h2><?= $clientes ?></h2>
    </div>

    <div class="card">
        <h3>Veículos</h3>
        <h2><?= $veiculos ?></h2>
    </div>

    <div class="card">
        <h3>Aluguéis</h3>
        <h2><?= $aluguels ?></h2>
    </div>

    <div class="card">
        <h3>Pagamentos</h3>
        <h2><?= $pagamentos ?></h2>
    </div>

    <div class="card">
    <h3>Disponíveis</h3>
    <h2><?= $veiculosDisponiveis ?></h2>
</div>

    
</div>

</body>
</html>