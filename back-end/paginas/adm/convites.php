
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../../funcoes/conexao.php');
require_once('../../funcoes/funcoesadm.php');
$id_user = $_SESSION['id_user'];
verificaradm($pdo, $id_user);
$sql = $pdo->query("SELECT * FROM convite_adm WHERE revogado_em IS NULL ORDER BY expira_em DESC");
$convites = $sql->fetchAll(PDO::FETCH_ASSOC);
if (isset($_GET['cancelar'])) {
    $id_convite = $_GET['cancelar'];
    if ($id_convite) {
        $stmt = $pdo->prepare("UPDATE convite_adm SET revogado_em = NOW() WHERE id_convite = :id AND usado_em IS NULL AND revogado_em IS NULL");
        $stmt->execute([
            ':id' => $id_convite
            ]);
    }
    header('Location: convites.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Convites</title>
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/convites.css">
</head>
<body>
    <main class="painel-convites">
        <section class="titulo-convites">
            <section>
                <h1>Convites de administradores</h1>
                <p>Gerencie os convites enviados para novos administradores.</p>
            </section>
            <a href="?aba=administradores" class="voltar-convites">Voltar</a>
        </section>
        <section class="tabela-convites-container">
            <table class="tabela-convites">
                <thead>
                    <tr>
                        <th>Token</th>
                        <th>CPF convidado</th>
                        <th>Validade</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($convites) > 0): ?>
                        <?php foreach ($convites as $convite): ?>
                            <tr>
                                <td class="token-convite"><?= htmlspecialchars($convite['codigo_hash'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($convite['cpf_convidado'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($convite['expira_em'])) ?></td>
                                <td>
                                    <?php if ($convite['usado_em'] === null): ?>
                                        <?php if (strtotime($convite['expira_em']) < time()): ?>
                                            <span class="status-convite expirado">Expirado</span>
                                        <?php else: ?>
                                            <span class="status-convite pendente">Não utilizado</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="status-convite utilizado">Utilizado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($convite['usado_em'] === null && strtotime($convite['expira_em']) >= time()): ?>
                                        <a href="convites.php?cancelar=<?= $convite['id_convite'] ?>" class="cancelar-convite" onclick="return confirm('Deseja realmente cancelar este convite?')">Cancelar</a>
                                    <?php else: ?>
                                        <span class="acao-indisponivel">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="nenhum-convite">Nenhum convite encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
    <script src="../../../front-end/js/adm.js"></script>
</body>
</html>
