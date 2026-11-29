<?php
    session_start();

    require_once('../funcoes/conexao.php');

    if (!isset($_SESSION['cadastro_concluido'])) {
        header("location:login.php");
        exit();
    }

    $idUser = $_SESSION['id_user'];

    if (!isset($_GET['produto'])) {
    header('Location: produtos.php');
    exit();
}

$idProduto = (int) $_GET['produto'];

$sqlProduto = $pdo->prepare(
    'SELECT * FROM produtos WHERE id_produto = :produto'
);
$sqlProduto->execute(['produto' => $idProduto]);
$infoProduto = $sqlProduto->fetch(PDO::FETCH_ASSOC);

if (!$infoProduto) {
    echo '<h1>Produto não encontrado.</h1>';
    exit();
}

$mensagemCarrinho = '';

if (isset($_POST['adicionar_carrinho'])) {
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
    $estoque = $infoProduto['quantidade'];

    if ($quantidade === false || $quantidade < 1) {
        $mensagemCarrinho = 'Informe uma quantidade válida.';
        header("Location:visao-produto.php?produto=$idProduto");
    } elseif ($quantidade > $estoque) {
        $mensagemCarrinho = 'Quantidade maior que o estoque disponível.';
    } else {
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }

        $quantidadeAtual = $_SESSION['carrinho'][$idProduto]['quantidade'] ?? 0;
        $novaQuantidade = $quantidadeAtual + $quantidade;

        if ($novaQuantidade > $estoque) {
            $mensagemCarrinho = 'A quantidade total no carrinho excede o estoque disponível.';
        } else {
            $_SESSION['carrinho'][$idProduto] = [
                'img_url' => $infoProduto['img_url'],
                'nome' => $infoProduto['nome'],
                'preco' => $infoProduto['preco_venda'],
                'quantidade_disponivel' => $infoProduto['quantidade'],
                'quantidade' => $novaQuantidade,
            ];
            $mensagemCarrinho = 'Produto adicionado ao carrinho.';
            $_SESSION['quantidade_carrinho'] = array_sum(
                array_map('intval', array_column($_SESSION['carrinho'], 'quantidade'))
            );
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../front-end/css/main.css">
    <link rel="stylesheet" href="../../front-end/css/pages/visao-produto.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <title>Pettisco - <?php echo htmlspecialchars($infoProduto['nome']); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../componentes/header.php'; ?>
    <?php
        if ($infoProduto['ativo'] == 1){
        
    ?>
    <main>
        <section class="informacoes">
            <section class="imagens">
                <img src="<?php echo htmlspecialchars('../../front-end/' . ($infoProduto['img_url'] ?: 'img/produtos/produto-sem-foto.png')); ?>" alt="Imagem do produto <?php echo htmlspecialchars($infoProduto['nome']); ?>">
            </section>

            <section class="informacoes-produto">
                <h1 class="nome-produto"><?php echo htmlspecialchars($infoProduto['nome'] ?: 'Produto sem nome!'); ?></h1>

                <section>
                    <h3><?php echo $infoProduto['quantidade']?> disponíveis</h3>
                    <h4><?php echo 'R$ '.$infoProduto['preco_venda']; ?></h4>
                </section>
                <p class="resumo-produto"><?php echo htmlspecialchars($infoProduto['resumo_descricao'] ?: 'Produto sem descrição'); ?></p>

                <form action="" method="POST" name="quantidade-compra">
                    <button type="button" id="diminuir">-</button>
                    <input type="number" id="quantidade" name="quantidade" value="1" min="1" max="<?php echo (int) $infoProduto['quantidade']; ?>" required >
                    <button type="button" id="aumentar">+</button>
                    <button type="submit" name="adicionar_carrinho" value="1">
                        Adicionar à carrinho
                    </button>
                </form>
                <?php if ($mensagemCarrinho !== ''): ?>
                    <p id="mensagem-carrinho"><?php echo htmlspecialchars($mensagemCarrinho); ?></p>
                    <?php endif; ?>
            </section>
        </section>
        <section class="descricao-produto">
            <p><?=$infoProduto['descricao']?></p>
        </section>
    <?php
        } else {
            echo'<h1>Produto indisponível</h1>';
        }
    ?>

    <a class="btn-voltar" href="produtos.php"><b>Voltar</b></a>
    </main>

    <script>
        const quantidade = document.getElementById('quantidade');
        const diminuir = document.getElementById('diminuir');
        const aumentar = document.getElementById('aumentar');
        const mensagem = document.getElementById('mensagem-carrinho');
        if (mensagem) {
            mensagem.style.color = 'green';
        }

        if (quantidade && diminuir && aumentar) {
            diminuir.addEventListener('click', () => {
                quantidade.value = Math.max(
                    Number(quantidade.min),
                    Number(quantidade.value) - 1
                );
            });

            aumentar.addEventListener('click', () => {
                quantidade.value = Math.min(
                    Number(quantidade.max),
                    Number(quantidade.value) + 1
                );
            });
        }
    </script>
    <?php require_once __DIR__ . '/../componentes/footer.php'; ?>
</body>
</html>