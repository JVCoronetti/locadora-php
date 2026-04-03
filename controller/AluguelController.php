<?php
require_once '../model/Aluguel.php';
require_once '../config/database.php';

$db = (new Database())->connect();
$aluguel = new Aluguel($db);

$acao = $_GET['acao'];

if ($acao == "create") {
    $aluguel->create($_POST['id_cliente'], $_POST['id_veiculo'], $_POST['data_inicio'], $_POST['data_fim']);
}

if ($acao == "delete") {
    $aluguel->delete($_GET['id']);
}

header("Location: ../view/alugueis.php");
?>