<?php
require_once('../../funcoes/conexao.php');
require('../../funcoes/funcoesadm.php');
session_start();
$id_user = $_SESSION['id_user'];
verificaradm($pdo, $id_user);
$especies = $pdo->query("SELECT * FROM especie ORDER BY nome_especie ASC")->fetchAll(PDO::FETCH_ASSOC);
$categorias = $pdo->query("SELECT id_categoria, nome_categoria FROM categoria ORDER BY nome_categoria ASC")->fetchAll(PDO::FETCH_ASSOC);

$mensagem = '';
$tipo_mensagem = '';

if (isset($_POST['cadastrar'])) {
    $nome = trim($_POST['nome_categoria']);
    $identificador = trim($_POST['identificador']);
    $descricao = trim($_POST['descricao']);
    $especie = !empty($_POST['id_especie']) ? $_POST['id_especie'] : null;
    $categoria_pai = !empty($_POST['categoria_pai_id']) ? $_POST['categoria_pai_id'] : null;
    $ordem = (int) $_POST['ordem_exibicao'];
    $ativo = isset($_POST['ativo']) ? 1 : 0;
    if (empty($nome) || empty($identificador)) {
        $mensagem = 'Preencha o nome da categoria.';
        $tipo_mensagem = 'erro';
    } else {
        $sql = "SELECT id_categoria FROM categoria WHERE identificador = :identificador";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':identificador' => $identificador]);
        if ($stmt->fetch()) {
            $mensagem = 'Já existe uma categoria com esse identificador.';
            $tipo_mensagem = 'erro';
        } else {
            $sql = "INSERT INTO categoria
                (identificador, nome_categoria, descricao, id_especie, categoria_pai_id, ordem_exibicao, ativo)
                VALUES
                (:identificador, :nome, :descricao, :especie, :categoria_pai, :ordem, :ativo)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':identificador' => $identificador,
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':especie' => $especie,
                ':categoria_pai' => $categoria_pai,
                ':ordem' => $ordem,
                ':ativo' => $ativo
            ]);
            header('Location: cadastrar_categoria.php?sucesso=1');
            exit;
        }
    }
}

if (isset($_GET['sucesso'])) {
    $mensagem = 'Categoria cadastrada com sucesso!';
    $tipo_mensagem = 'sucesso';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Cadastrar Categoria</title>
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/cadastrar_categoria.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
</head>
<body>
<main class="pagina-categoria">
    <section class="painel-categoria">
        <form method="POST" class="form-categoria">
            <?php if (!empty($mensagem)): ?>
                <p class="mensagem <?= $tipo_mensagem ?>">
                    <?php echo $mensagem; ?>
                </p>
            <?php endif; ?>
            <section class="campo">
                <label for="nome_categoria">Nome da categoria:</label>
                <input
                    type="text"
                    id="nome_categoria"
                    name="nome_categoria"
                    placeholder="Digite o nome da categoria"
                    maxlength="120"
                    required
                >
            </section>
            <section class="campo">
                <label for="identificador">Identificador:</label>
                <input
                    type="text"
                    id="identificador"
                    name="identificador"
                    placeholder="Será gerado automaticamente"
                    maxlength="120"
                    required
                >
            </section>
            <section class="campo">
                <label for="descricao">Descrição:</label>
                <textarea
                    id="descricao"
                    name="descricao"
                    placeholder="Descreva a categoria"
                ></textarea>
            </section>
            <section class="campo">
                <label for="id_especie">Espécie:</label>
                <select name="id_especie" id="id_especie">
                    <option value="">Todas as espécies</option>

                    <?php foreach ($especies as $especie): ?>
                        <option value="<?= $especie['id_especie'] ?>">
                            <?= htmlspecialchars($especie['nome_especie'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </section>
            <section class="campo">
                <label for="categoria_pai_id">Categoria pai:</label>
                <select name="categoria_pai_id" id="categoria_pai_id">
                    <option value="">Nenhuma (categoria principal)</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= $categoria['id_categoria'] ?>">
                            <?= htmlspecialchars($categoria['nome_categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </section>
            <section class="campo">
                <label for="ordem_exibicao">Ordem de exibição:</label>
                <input
                    type="number"
                    id="ordem_exibicao"
                    name="ordem_exibicao"
                    value="0"
                    min="0"
                >
            </section>
            <label class="campo-ativo">
                <input type="checkbox" name="ativo" value="1" checked>
                Categoria ativa
            </label>
            <section class="acoes-categoria">
                <button type="submit" name="cadastrar" class="botao-principal">
                    Cadastrar categoria
                </button>
            </section>
        </form>
    </section>
</main>
<script src="../../../front-end/js/cadastrar_categoria.js"></script>
</body>
</html>