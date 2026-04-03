<?php
require_once '../model/Pagamento.php';
require_once '../config/database.php';

$db = (new Database())->connect();
$pagamento = new Pagamento($db);

$acao = $_GET['acao'];

if ($acao == "create") {
    $pagamento->create($_POST['id_aluguel'], $_POST['valor'], $_POST['status']);
}

if ($acao == "delete") {
    $pagamento->delete($_GET['id']);
}

header("Location: ../view/pagamentos.php");
?>