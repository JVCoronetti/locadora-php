<?php
require_once '../config/database.php';

$db = (new Database())->connect();

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM cliente WHERE id=?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();
?>

<h2>Editar Cliente</h2>

<form method="POST" action="../controller/ClienteController.php?acao=update">
    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    Nome:
    <input type="text" name="nome" value="<?= $cliente['nome'] ?>"><br>

    CPF:
    <input type="text" name="cpf" value="<?= $cliente['cpf'] ?>"><br>

    Telefone:
    <input type="text" name="telefone" value="<?= $cliente['telefone'] ?>"><br>

    <button>Atualizar</button>
</form>