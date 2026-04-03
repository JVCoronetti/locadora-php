<?php
require_once '../config/database.php';
require_once '../model/Pagamento.php';

$db = (new Database())->connect();
$pagamento = new Pagamento($db);
$dados = $pagamento->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Pagamentos</title>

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
<h2>Registrar Pagamento</h2>

<form method="POST" action="../controller/PagamentoController.php?acao=create">
ID Aluguel:
<input type="number" name="id_aluguel">

Valor:
<input type="number" step="0.01" name="valor">

Status:
<input type="text" name="status">

<button>Cadastrar</button>
</form>
</div>

<h2>Lista de Pagamentos</h2>

<table>
<tr><th>ID</th><th>Valor</th><th>Ação</th></tr>

<?php foreach ($dados as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['valor'] ?></td>
<td>
<a href="../controller/PagamentoController.php?acao=delete&id=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>