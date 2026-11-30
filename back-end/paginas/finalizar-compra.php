<?php
session_start();

require_once('../funcoes/conexao.php');

if (!isset($_SESSION['cadastro_concluido'])) {
    header('Location: login.php');
    exit();
}

$itensCompra = $_SESSION['compra-finalizada']['itens'] ?? [];
$quantidadeTotal = array_sum(array_column($itensCompra, 'quantidade'));
$totalProdutos = array_sum(array_column($itensCompra, 'subtotal'));
$frete = $_SESSION['compra-finalizada']['valor_frete'] ?? 0;
$totalCompra = $totalProdutos + $frete;

$a = 0;
$idTodosProdutos = [];
while ($a < count($itensCompra)) {
    $idTodosProdutos[] = $itensCompra[$a]['id_produto'];
    $a += 1;
}

if (!empty($idTodosProdutos)) {
    $parametros = implode(',', array_fill(0, count($idTodosProdutos), '?'));
    $sqlProdutos = $pdo->prepare("SELECT * FROM produtos WHERE id_produto IN ($parametros)");
    $sqlProdutos->execute($idTodosProdutos);
    $infoProdutos = array_column($sqlProdutos->fetchAll(PDO::FETCH_ASSOC), null, 'id_produto');

    if (empty($_SESSION['compra-finalizada']['pedido_id'])) {

        try {
            $salvarPedido = $pdo->prepare('INSERT INTO pedido (id_user, data_compra, valor_total, comprado_em) VALUES (:id_user, :data_compra, :valor_total, NOW())');
            $salvarPedido->execute([
                'id_user' => $_SESSION['id_user'],
                'data_compra' => date('Y-m-d H:i:s'),
                'valor_total' => $totalCompra,
            ]);

            $idPedido = $pdo->lastInsertId();
            $salvarItens = $pdo->prepare('INSERT INTO pedido_item (id_pedido, id_produto, quantidade, preco_unitario) VALUES (:id_pedido, :id_produto, :quantidade, :preco_unitario)');
            foreach ($itensCompra as $item) {
                $salvarItens->execute([
                    'id_pedido' => $idPedido,
                    'id_produto' => $item['id_produto'],
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $item['preco_unitario'],
                ]);
            }

            $atualizarEstoque = $pdo->prepare('UPDATE produtos SET quantidade = quantidade - :quantidade WHERE id_produto = :id_produto');
            foreach ($itensCompra as $item) {
                $atualizarEstoque->execute([
                    'quantidade' => $item['quantidade'],
                    'id_produto' => $item['id_produto'],
                ]);
            }
            $_SESSION['compra-finalizada']['pedido_id'] = $idPedido;

        } catch (Exception $e) {
            $pdo->rollBack();
            echo 'Erro ao finalizar a compra: ' . $e->getMessage();
            exit();
        }
    }
}

$mensagemErro = !empty($itensCompra)
    ? 'Confira os produtos incluídos na sua compra.'
    : 'Não foi possível localizar produtos para esta compra.';


?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../front-end/css/main.css">
    <link rel="stylesheet" href="../../front-end/css/pages/finalizar-compra.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon">
    <title>Pettisco - Compra Finalizada</title>
</head>
<body>
    <?php require_once __DIR__ . '/../componentes/header.php'; ?>

    <main class="compra-finalizada">
        <section class="carrinho-cabecalho">
            <span class="carrinho-titulo-icone">
                <i data-lucide="<?= !empty($itensCompra) ? 'circle-check' : 'shopping-cart' ?>" aria-hidden="true"></i>
            </span>
            <section>
                <h1><?= !empty($itensCompra) ? 'Compra finalizada' : 'Finalizar compra' ?></h1>
                <p>
                    <?=$mensagemErro?>
                </p>
            </section>
        </section>

        <?php if (empty($itensCompra)): ?>
            <section class="carrinho-coluna-itens">
                <section class="carrinho-vazio">
                    <p>Volte ao carrinho e selecione os produtos que deseja finalizar.</p>
                </section>
                <a class="carrinho-continuar-comprando" href="carrinho.php">
                    Voltar ao carrinho
                </a>
            </section>
        <?php else: ?>
            <section class="carrinho-coluna-itens">
                <h2>Produtos da compra</h2>
                <section class="carrinho-itens">
                    <?php foreach ($itensCompra as $item):
                        $nome = $infoProdutos[$item['id_produto']]['nome'] ?? 'Produto indisponível';
                        $imagem = $infoProdutos[$item['id_produto']]['img_url'] ?? '';
                        $imagem = $imagem ?: '../../front-end/img/produtos/produto-sem-foto.png';
                    ?>
                        <section class="carrinho-item">
                            <section class="tudo">
                                <section class="parte-imagem">
                                    <img class="carrinho-imagem" src="<?= htmlspecialchars($imagem) ?>" alt="<?= htmlspecialchars($nome) ?>">
                                </section>
                                <section>
                                    <p class="nome-produto"><?= htmlspecialchars($nome) ?></p>
                                    <p>Quantidade: <?= $item['quantidade'] ?></p>
                                    <p>Preço unitário: R$ <?=$item['preco_unitario'] ?></p>
                                </section>
                            </section>
                            <p class="carrinho-subtotal">Subtotal: R$ <?=$item['subtotal'] ?></p>
                        </section>
                    <?php endforeach; ?>
                </section>
            </section>

            <section class="total">
                <header class="total-cabecalho">
                    <i data-lucide="receipt" aria-hidden="true"></i>
                    <h2>Resumo da compra</h2>
                </header>
                <div class="total-conteudo">
                    <p class="total-linha">
                        <span>Produtos (<?= $quantidadeTotal ?>)</span>
                        <span>R$ <?=$totalProdutos?></span>
                    </p>
                    <p class="total-linha">
                        <span>Frete</span>
                        <span>R$ <?=$frete ?></span>
                    </p>
                    <p class="total-valor">
                        <span>Total</span>
                        <span>R$ <?=$totalCompra?></span>
                    </p>
                </div>
            </section>
            <a class="carrinho-continuar-comprando" href="produtos.php">
                Continuar comprando
            </a>
        <?php endif; ?>
    </main>

    <?php require_once __DIR__ . '/../componentes/footer.php'; ?>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
