<?php
require_once '../config/database.php';
require_once '../model/Aluguel.php';

$db = (new Database())->connect();
$aluguel = new Aluguel($db);
$dados = $aluguel->read();

?>



<!DOCTYPE html>
<html>
<head>
<title>Aluguéis</title>

<style>
body { font-family: Arial; background: #f4f6f9; padding: 20px; }
.menu a { margin-right: 10px; padding: 10px; background: #007bff; color: white; border-radius: 5px; text-decoration: none; }
.voltar { background: #6c757d; }
.form-box { background: white; padding: 20px; border-radius: 10px; width: 400px; margin-bottom: 20px; }
input { width: 100%; padding: 10px; margin-bottom: 10px; }
button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; }
table { width: 100%; background: white; border-collapse: collapse; }
th { background: #333; color: white; }
td, th { padding: 10px; text-align: center; }
</style>
</head>

<body>

<div class="menu">
<a href="index.php" class="voltar">⬅ Dashboard</a>
</div>

<div class="form-box">
<h2>Registrar Aluguel</h2>

<form method="POST" action="../controller/AluguelController.php?acao=create">
ID Cliente:
<input type="number" name="id_cliente">

ID Veículo:
<input type="number" name="id_veiculo">

Data Início:
<input type="date" name="data_inicio">

Data Fim:
<input type="date" name="data_fim">

<button>Cadastrar</button>
</form>
</div>

<h2>Lista de Aluguéis</h2>

<table>
<tr><th>ID</th><th>Cliente</th><th>Veículo</th><th>Ação</th></tr>

<?php foreach ($dados as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['cliente_nome'] ?></td>
<td><?= $row['veiculo_modelo'] ?></td>
<td>
<a href="../controller/AluguelController.php?acao=delete&id=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>