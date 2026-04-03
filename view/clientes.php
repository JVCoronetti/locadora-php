<?php
require_once '../config/database.php';
require_once '../model/Cliente.php';

$db = (new Database())->connect();
$cliente = new Cliente($db);
$dados = $cliente->read();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>

<style>
body { font-family: Arial; background: #f4f6f9; padding: 20px; }

.menu a {
    margin-right: 10px;
    padding: 10px 15px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.voltar { background: #6c757d; }

.form-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

input { width: 100%; padding: 10px; margin-bottom: 10px; }

button {
    background: #28a745;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
}

th { background: #333; color: white; }

td, th { padding: 10px; text-align: center; }
</style>
</head>

<body>

<div class="menu">
    <a href="index.php" class="voltar">⬅ Dashboard</a>
</div>

<div class="form-box">
<h2>Cadastrar Cliente</h2>

<form method="POST" action="../controller/ClienteController.php?acao=create">
    Nome:
    <input type="text" name="nome" required>

    CPF:
    <input type="text" name="cpf" required>

    Telefone:
    <input type="text" name="telefone">

    <button>Cadastrar</button>
</form>
</div>

<h2>Lista de Clientes</h2>

<table>
<tr><th>ID</th><th>Nome</th><th>Ação</th></tr>

<?php foreach ($dados as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nome'] ?></td>
<td>
<a href="editar_cliente.php?id=<?= $row['id'] ?>">Editar</a> |
<a href="../controller/ClienteController.php?acao=delete&id=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>