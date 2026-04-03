<?php
require_once '../model/Veiculo.php';
require_once '../config/database.php';

$db = (new Database())->connect();
$veiculo = new Veiculo($db);

$acao = $_GET['acao'];

if ($acao == "create") {
    $veiculo->create($_POST['modelo'], $_POST['marca'], $_POST['ano'], $_POST['status']);
}

if ($acao == "delete") {
    $veiculo->delete($_GET['id']);
}

header("Location: ../view/veiculos.php");
?>