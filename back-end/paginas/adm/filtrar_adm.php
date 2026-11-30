<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idUser = $_SESSION['id_user'] ?? null;

    require_once('../../funcoes/conexao.php');
    require('../../funcoes/funcoesadm.php');
    verificaradm($pdo, $idUser);


$ordem = $_GET['ordem'] ?? 'nome_asc';
$ordenacoes = [
    'nome_asc' => 'username ASC',
    'nome_desc' => 'username DESC',
    'data_asc' => 'criado_em ASC',
    'data_desc' => 'criado_em DESC'
];
$orderBy = $ordenacoes[$ordem] ?? $ordenacoes['nome_asc'];
$sql = $pdo->query("SELECT id_user, username, cpf, email, foto_url FROM user WHERE adm = true AND cpf != '676.767.676-67' ORDER BY $orderBy");
header('Content-Type: application/json; charset=utf-8');
echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));
?>
