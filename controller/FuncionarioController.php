<?php
require_once '../model/Funcionario.php';
require_once '../config/database.php';

$db = (new Database())->connect();
$funcionario = new Funcionario($db);

$acao = $_GET['acao'];

if ($acao == "create") {
    $funcionario->create($_POST['nome'], $_POST['login'], $_POST['senha']);
}

if ($acao == "delete") {
    $funcionario->delete($_GET['id']);
}

header("Location: ../view/funcionarios.php");
?>