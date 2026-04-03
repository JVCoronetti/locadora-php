<?php
require_once '../model/Cliente.php';
require_once '../config/database.php';

$db = (new Database())->connect();
$cliente = new Cliente($db);

$acao = $_GET['acao'] ?? '';

if ($acao == "create") {
    $cliente->create($_POST['nome'], $_POST['cpf'], $_POST['telefone']);
}

if ($acao == "delete") {
    $cliente->delete($_GET['id']);
}

if ($acao == "update") {
    $sql = "UPDATE cliente SET nome=?, cpf=?, telefone=? WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['nome'], $_POST['cpf'], $_POST['telefone'], $_POST['id']]);
}

header("Location: ../view/clientes.php");
?>
