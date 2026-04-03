<?php
require_once '../config/database.php';
require_once '../model/Funcionario.php';

$db = (new Database())->connect();
$funcionario = new Funcionario($db);
$dados = $funcionario->read();
?>

<!DOCTYPE html>
<html>
<head>
<title>Funcionários</title>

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
<h2>Cadastrar Funcionário</h2>

<form method="POST" action="../controller/FuncionarioController.php?acao=create">
Nome:
<input type="text" name="nome">

Login:
<input type="text" name="login">

Senha:
<input type="password" name="senha">

<button>Cadastrar</button>
</form>
</div>

<h2>Lista de Funcionários</h2>

<table>
<tr><th>ID</th><th>Nome</th><th>Ação</th></tr>

<?php foreach ($dados as $row): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['nome'] ?></td>
<td>
<a href="../controller/FuncionarioController.php?acao=delete&id=<?= $row['id'] ?>">Excluir</a>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>