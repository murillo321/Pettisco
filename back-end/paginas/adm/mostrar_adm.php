<?php
    require_once('../../funcoes/conexao.php');
    require('../../funcoes/funcoesadm.php');
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $id_user = $_SESSION['id_user'] ?? null;
    verificaradm($pdo, $id_user);

    $sql = $pdo->query("SELECT id_user, username, cpf, email, foto_url FROM user WHERE adm = true AND cpf != '676.767.676-67' ORDER BY username ASC");
    $adm = $sql->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['convite'])) {
        $cpf = $_POST['cpf'];
        $expira = str_replace('T', ' ', $_POST['expira']);
        if (!empty($cpf) && !empty($expira)) {
            $sql = 'SELECT * FROM convite_adm WHERE cpf_convidado = :cpf AND usado_em IS NULL';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':cpf' => $cpf]);
            $existe = $stmt->fetchColumn();
            if ($existe) {
                echo '<script>alert("Convite já criado para esse cpf"); window.location.href="adm.php?aba=administradores";</script>';
                exit;
            }
            $token = bin2hex(random_bytes(4));
            $sql = 'INSERT INTO convite_adm (codigo_hash, cpf_convidado, id_adm_criador, expira_em) VALUES (:token, :cpf, :id, :expira)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':token' => $token, ':cpf' => $cpf, ':id' => $id_user, ':expira' => $expira]);
            header('Location: adm.php?aba=administradores&token=' . $token);
            exit;
        } else {
            echo '<script>alert("Preencha todos os dados!"); window.location.href="adm.php?aba=administradores";</script>';
            exit;
        }
    }

    $token = '';
    if (isset($_GET['token'])) {
        $token = $_GET['token'];
    }

    if (isset($_GET['id'])) {
        $sql = $pdo->prepare('SELECT * FROM user WHERE id_user = :id');
        $sql->execute([':id' => $id_user]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        if ($result['cpf'] !== '676.767.676-67') {
            echo '<script>alert("Você não tem permissão para isso!"); window.location.href="adm.php?aba=administradores";</script>';
            exit;
        }
        $sql = $pdo->prepare('SELECT * FROM user WHERE id_user = :id');
        $sql->execute([':id' => $_GET['id']]);
        $result = $sql->fetch(PDO::FETCH_ASSOC);
        $excluir = $_GET['id'];
        $sql = $pdo->prepare('UPDATE user SET adm = 0 WHERE id_user = :id');
        $sql->execute([':id' => $excluir]);
        echo '<script>alert("O user: ' . $result['username'] . ', com o cpf: ' . $result['cpf'] . ' não é mais um administrador!"); window.location.href="adm.php?aba=administradores";</script>';
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Administradores</title>
    <link rel="stylesheet" href="../../../front-end/css/variables.css">
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/mostrar_adm.css">
</head>
<body>
    <div class="pagina-adm">
        <section class="acoes-lista">
            <button id="abrir_modal" onclick="abrir_modal()" class="gerar-convite">Gerar código de convite</button>
            <form name="filtro" id="filtro">
                <select name="ordem" id="ordem">
                    <option value="nome_asc">Nome (A - Z)</option>
                    <option value="nome_desc">Nome (Z - A)</option>
                    <option value="data_asc">Mais antigos</option>
                    <option value="data_desc">Mais recentes</option>
                </select>
            </form>
        </section>

        <dialog id="modal1">
            <form name="cadastro_adm" action="#" method="POST">
                <h2>Gerar convite</h2>
                <section class="campo-modal">
                    <label for="cpf">CPF</label>
                    <div class="input-icone">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20v-1.2a7 7 0 0 1 14 0V20"/></svg>
                        <input type="text" name="cpf" id="cpf" maxlength="14" placeholder="Digite o CPF" autocomplete="off" required>
                    </div>
                </section>
                <section class="campo-modal">
                    <label for="expira">Data de expiração</label>
                    <div class="input-icone">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M7 3v4M17 3v4M3.5 9.5h17"/></svg>
                        <input type="datetime-local" name="expira" id="expira" min="<?= date('Y-m-d\\TH:i') ?>" required>
                    </div>
                </section>
                <section class="acoes-modal">
                    <button type="submit" value="1" name="convite" class="botao-principal">Gerar convite</button>
                    <button type="button" class="botao-secundario" onclick="fechar_modal()">Cancelar</button>
                </section>
            </form>
        </dialog>
        <dialog id="modal2" data-abrir="<?= isset($_GET['token']) ? 'true' : 'false' ?>">
            <p>Token gerado é: <?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?></p>
            <button type="button" class="botao-secundario" onclick="fechar_modal2()">Fechar</button>
        </dialog>

        <section class="painel-adm">
            <div class="tabela-scroll">
                <table class="tabela-adm">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Email</th>
                            <th>Excluir</th>
                        </tr>
                    </thead>
                    <tbody id="corpo-tabela-adm">
                    <?php if (empty($adm)): ?>
                        <tr><td colspan="5" class="sem-adm">Nenhum administrador cadastrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($adm as $admin): ?>
                        <tr class="linha-adm">
                            <td><img src="../../../front-end/img/<?= $admin['foto_url'] ?>" class="foto-perfil" alt="Foto de <?= $admin['username'] ?>"></td>
                            <td class="nome"><?= $admin['username'] ?></td>
                            <td><?= $admin['cpf'] ?></td>
                            <td><?= $admin['email'] ?></td>
                            <td><a href="adm.php?aba=administradores&id=<?= $admin['id_user'] ?>" data-nome="<?=$admin['username'] ?>" onclick="return confirm('Deseja mesmo remover de administrador o usuário: ' + this.dataset.nome + '?')" class="excluir-adm">Excluir adm</a></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <p class="link-convites"><a href="adm.php?aba=convites">Ver convites</a></p>
    </div>
    <script src="../../../front-end/js/adm.js"></script>
</body>
</html>