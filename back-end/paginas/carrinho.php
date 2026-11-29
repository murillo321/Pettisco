<?php
session_start();

if (!isset($_SESSION['cadastro_concluido'])) {
    header('Location: login.php');
    exit();
}

$carrinho = $_SESSION['carrinho'] ?? [];
$produtosSelecionados = array_keys($carrinho);
$mensagem = '';
$frete = 15.90;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produtosSelecionados = $_POST['produtos_selecionados'] ?? [];
    $produtosSelecionados = is_array($produtosSelecionados)
        ? array_intersect(array_keys($carrinho), array_filter($produtosSelecionados, 'is_scalar'))
        : [];

    if (isset($_POST['remover_selecionados'])) {
        foreach ($produtosSelecionados as $idProduto) {
            unset($carrinho[$idProduto]);
        }
    }

    if (isset($_POST['atualizar_quantidade'])) {
        $idProduto = $_POST['id_produto'] ?? 0;
        $quantidade = $_POST['quantidade'] ?? 0;

        if (!isset($carrinho[$idProduto])) {
            $mensagem = 'Produto não encontrado no carrinho.';
        } elseif ($quantidade < 1) {
            $mensagem = 'Informe uma quantidade válida.';
        } elseif ($quantidade > $carrinho[$idProduto]['quantidade_disponivel']) {
            $mensagem = 'Quantidade superior ao estoque.';
        } else {
            $carrinho[$idProduto]['quantidade'] = $quantidade;
        }
    }

    $_SESSION['carrinho'] = $carrinho;
    $_SESSION['quantidade_carrinho'] = array_sum(array_column($carrinho, 'quantidade'));

    if (isset($_POST['remover_selecionados'])) {
        header('Location: carrinho.php');
        exit();
    }
}

$totalCentavos = 0;
$quantidadeProdutos = 0;

foreach ($produtosSelecionados as $idSelecionado) {
    $item = $carrinho[$idSelecionado];
    $totalCentavos += round($item['preco'] * 100) * $item['quantidade'];
    $quantidadeProdutos += $item['quantidade'];
}

$freteCentavos = $quantidadeProdutos > 0 ? $freteFixoCentavos : 0;
$totalCompraCentavos = $totalCentavos + $freteCentavos;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_compra'])) {
    if (empty($produtosSelecionados)) {
        header('Location: carrinho.php');
        exit();
    }

    $itensCompra = [];

    foreach ($produtosSelecionados as $idProduto) {
        $item = $carrinho[$idProduto];

        if ($item['quantidade'] < 1 || $item['quantidade'] > $item['quantidade_disponivel']) {
            header('Location: carrinho.php');
            exit();
        }

        $itensCompra[] = [
            'id_produto' => $idProduto,
            'quantidade' => $item['quantidade'],
            'preco_unitario' => $item['preco'],
            'subtotal' => round($item['preco'] * 100) * $item['quantidade'] / 100,
        ];
    }

    $_SESSION['compra-finalizada'] = [
        'itens' => $itensCompra,
        'total_produtos' => number_format($totalCentavos / 100, 2, '.', ''),
        'valor_frete' => number_format($freteCentavos / 100, 2, '.', ''),
    ];

    header('Location: finalizar-compra.php');
    exit();
}

$resumo = [
    'quantidade' => $quantidadeProdutos,
    'valor_formatado' => number_format($totalCentavos / 100, 2, ',', '.'),
    'frete_formatado' => number_format($freteCentavos / 100, 2, ',', '.'),
    'total_formatado' => number_format($totalCompraCentavos / 100, 2, ',', '.'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['atualizar_quantidade']) || isset($_POST['atualizar_resumo']))) {
    $resposta = [
        'sucesso' => $mensagem === '',
        'mensagem' => $mensagem,
        'contador' => $_SESSION['quantidade_carrinho'],
        'resumo' => $resumo,
    ];

    if (isset($_POST['atualizar_quantidade'])) {
        $item = $carrinho[$idProduto] ?? [];
        $resposta['quantidade'] = $item['quantidade'] ?? 0;
        $resposta['subtotal'] = number_format(($item['preco'] ?? 0) * ($item['quantidade'] ?? 0), 2, ',', '.');
    }

    echo json_encode($resposta);
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../front-end/css/main.css">
    <link rel="stylesheet" href="../../front-end/css/pages/carrinho.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon">
    <title>Pettisco - Carrinho</title>
</head>
<body>
    <?php require_once __DIR__ . '/../componentes/header.php'; ?>

    <main class="carrinho-pagina">
        <section class="carrinho-cabecalho">
            <span class="carrinho-titulo-icone">
                <i data-lucide="shopping-cart" aria-hidden="true"></i>
            </span>
            <section>
                <h1>Seu carrinho</h1>
                <p>Revise seus itens e finalize sua compra.</p>
            </section>
        </section>

        <p id="mensagem-carrinho" role="status" hidden></p>

        <section class="carrinho-coluna-itens">
            <?php if (empty($carrinho)): ?>
                <section class="carrinho-vazio">
                    <section class="parte-icone">
                        <i class="carrinho-sem-itens" data-lucide="shopping-cart" aria-hidden="true"></i>
                    </section>
                    <p>Seu carrinho está vazio</p>
                </section>
            <?php else: ?>
                <section class="carrinho-itens">
                    <?php foreach ($carrinho as $idProduto => $item):
                        $nome = $item['nome'];
                        $imagem = $item['img_url'] ?: '../../front-end/img/produtos/produto-sem-foto.png';
                        $preco = $item['preco'];
                        $quantidadeAtual = $item['quantidade'];
                        $estoque = $item['quantidade_disponivel'];
                    ?>
                        <section class="carrinho-item">
                            <section class="tudo">
                                <section class="parte-imagem">
                                    <input type="checkbox" class="carrinho-checkbox" name="produtos_selecionados[]" value="<?= (int) $idProduto ?>" form="form-selecao-produtos" checked>
                                    <img class="carrinho-imagem" src="<?= htmlspecialchars($imagem) ?>" alt="<?= htmlspecialchars($nome) ?>">
                                </section>

                                <section>
                                    <p class="nome-produto"><?= htmlspecialchars($nome) ?></p>

                                    <form class="carrinho-form-quantidade" method="POST">
                                        <input type="hidden" name="id_produto" value="<?= (int) $idProduto ?>">
                                        <input type="hidden" name="atualizar_quantidade" value="1">
                                        <button type="button" data-quantidade="diminuir" aria-label="Diminuir quantidade">-</button>
                                        <input type="number" id="quantidade-<?= (int) $idProduto ?>" name="quantidade" value="<?= $quantidadeAtual ?>" min="1" max="<?= $estoque ?>" required>
                                        <button type="button" data-quantidade="aumentar" aria-label="Aumentar quantidade">+</button>
                                    </form>
                                </section>
                            </section>

                            <p class="carrinho-subtotal">R$ <?= number_format($preco * $quantidadeAtual, 2, ',', '.') ?></p>
                        </section>
                    <?php endforeach; ?>
                </section>

                <form id="form-selecao-produtos" class="carrinho-acoes" method="POST">
                    <input type="hidden" name="atualizar_resumo" value="1">
                    <label class="carrinho-selecionar-todos" for="selecionar-todos">
                        <input id="selecionar-todos" type="checkbox" checked>
                        Selecionar todos (<?= count($carrinho) ?>)
                    </label>
                    <button class="carrinho-remover-selecionados" type="submit" name="remover_selecionados" value="1">
                        <i data-lucide="trash-2" aria-hidden="true"></i>
                        Remover selecionados
                    </button>
                </form>

                <a class="carrinho-continuar-comprando" href="produtos.php">
                    <i data-lucide="arrow-left" aria-hidden="true"></i>
                    Continuar comprando
                </a>
            <?php endif; ?>
        </section>

        <section class="total">
            <header class="total-cabecalho">
                <i data-lucide="tag" aria-hidden="true"></i>
                <h2>Resumo da compra</h2>
            </header>
            <div class="total-conteudo">
                <p class="total-linha" id="resumo-produtos">
                    <span>Produtos (<?= $resumo['quantidade'] ?>)</span>
                    <span>R$ <?= $resumo['valor_formatado'] ?></span>
                </p>
                <p class="total-linha total-frete">
                    <span>Frete</span>
                    <span id="frete-valor">R$ <?= $resumo['frete_formatado'] ?></span>
                </p>
                <p class="total-valor"><span>Total</span><span id="total-produtos">R$ <?= $resumo['total_formatado'] ?></span></p>
                <button class="botao-continuar-compra" type="submit" form="form-selecao-produtos" name="finalizar_compra" value="1" <?= $resumo['quantidade'] === 0 ? 'disabled' : '' ?>>Finalizar compra</button>
            </div>
        </section>
    </main>
    <?php require_once __DIR__ . '/../componentes/footer.php'; ?>

    <script src="../../front-end/js/carrinho.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
