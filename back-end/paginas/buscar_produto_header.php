<?php
require_once __DIR__ . '/../funcoes/conexao.php';
header('Content-Type: application/json; charset=utf-8');
$pesquisa = trim($_GET['pesquisa'] ?? '');
if ($pesquisa === '') {
    echo json_encode([]);
    exit;
}
$sql = $pdo->prepare("SELECT id_produto, nome, preco, img_url FROM produtos WHERE nome LIKE ? LIMIT 6");
$sql->execute(['%' . $pesquisa . '%']);
$produtos = $sql->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($produtos, JSON_UNESCAPED_UNICODE);
?>