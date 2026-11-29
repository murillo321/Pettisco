<?php
if (!isset($_SESSION['cadastro_concluido'])) {
    header('Location: login.php');
    exit();
}
require_once('../../funcoes/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visão Geral - ADM</title>
</head>
<body>
    <h1>Visão Geral - ADM</h1>
</body>
</html>