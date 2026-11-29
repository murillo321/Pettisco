<?php
if (!isset($_SESSION['cadastro_concluido'])) {
    header('Location: login.php');
    exit();
}
require_once('../../funcoes/conexao.php');

$usuarios = $pdo->prepare('SELECT * FROM user');
$usuarios->execute();
$todosUsuarios = $usuarios->fetchAll(PDO::FETCH_ASSOC);
$totalAdms = 0;
$totalUsuariosNormais = 0;
$pets = $pdo->prepare('SELECT * FROM pet');
$pets->execute();
$totalPets = $pets->rowCount();

foreach ($todosUsuarios as $usuario) {
    if ($usuario['adm'] == 1) {
        $totalAdms++;
    }
}
foreach ($todosUsuarios as $usuario) {
    if ($usuario['adm'] == 0) {
        $totalUsuariosNormais++;
    }
}

$vendas = $pdo->prepare('SELECT * FROM pedido');
$vendas->execute();
$totalVendas = $vendas->rowCount();

$lucroTotal = 0;
$itensPedidos = $pdo->prepare('SELECT p.quantidade, p.preco_unitario, a.preco_custo FROM pedido_item AS p INNER JOIN produtos AS a ON p.id_produto = a.id_produto');
$itensPedidos->execute();
$todosItensPedidos = $itensPedidos->fetchAll(PDO::FETCH_ASSOC);

$produtos = $pdo->prepare('SELECT * FROM produtos');
$produtos->execute();
$produtos = $produtos->fetchAll(PDO::FETCH_ASSOC);
$totalProdutos = count($produtos);

foreach ($todosItensPedidos as $item) {
    $lucroTotal += $item['quantidade'] * ($item['preco_unitario'] - $item['preco_custo']);
}
$produtoMaisVendido = $pdo->prepare('SELECT p.id_produto, n.nome, SUM(p.quantidade) AS total_vendido
    FROM pedido_item AS p
    INNER JOIN produtos AS n
        ON p.id_produto = n.id_produto
    GROUP BY p.id_produto, n.nome
    ORDER BY total_vendido DESC
    LIMIT 1;');
$produtoMaisVendido->execute();
$produtoMaisVendido = $produtoMaisVendido->fetch(PDO::FETCH_ASSOC);

$ultimaVenda = $pdo->prepare('SELECT p.data_compra, p.valor_total, u.username FROM pedido AS p INNER JOIN user AS u ON p.id_user = u.id_user ORDER BY p.id_pedido DESC LIMIT 1');
$ultimaVenda->execute();
$ultimaVendaArray = $ultimaVenda->fetch(PDO::FETCH_ASSOC);

$consultaAgendamentosHoje = $pdo->prepare('SELECT * FROM agendamentos WHERE data = CURDATE() AND status = 1');
$consultaAgendamentosHoje->execute();
$agendamentosHoje = $consultaAgendamentosHoje->rowCount();

// O modo 1 considera a semana de segunda-feira a domingo.
$consultaAgendamentosSemana = $pdo->prepare('SELECT * FROM agendamentos WHERE YEARWEEK(data, 1) = YEARWEEK(CURDATE(), 1) AND status = 1');
$consultaAgendamentosSemana->execute();
$agendamentosSemana = $consultaAgendamentosSemana->rowCount();

?>
<link rel="stylesheet" href="../../../front-end/css/pages/visao-geral.css">
<section class="visao-geral">
    <header class="visao-geral-cabecalho">
        <h1>Visão Geral - ADM</h1>
        <p>Resumo da plataforma e principais indicadores.</p>
    </header>

    <section class="visao-geral-indicadores">
        <section class="visao-geral-cartao visao-geral-indicador">
            <h2>Usuários Cadastrados</h2>
            <p class="visao-geral-numero"><?= $totalUsuariosNormais ?></p>
        </section>
        <section class="visao-geral-cartao visao-geral-indicador">
            <h2>Pets Cadastrados</h2>
            <p class="visao-geral-numero"><?= $totalPets ?></p>
        </section>
        <section class="visao-geral-cartao visao-geral-indicador">
            <h2>Produtos Cadastrados</h2>
            <p class="visao-geral-numero"><?= $totalProdutos ?? '—' ?></p>
        </section>
        <section class="visao-geral-cartao visao-geral-indicador">
            <h2>Vendas Realizadas</h2>
            <p class="visao-geral-numero"><?= $totalVendas ?></p>
        </section>
    </section>

    <section class="visao-geral-paineis">
        <section class="visao-geral-cartao visao-geral-lucro">
            <h2>Lucro Total</h2>
            <p class="visao-geral-valor">R$ <?= number_format($lucroTotal, 2, ',', '.') ?></p>
        </section>
        <section class="visao-geral-cartao visao-geral-produto">
            <h2>Produto Mais Vendido</h2>
            <?php if ($produtoMaisVendido): ?>
                <p class="visao-geral-produto-nome"><?= $produtoMaisVendido['nome'] ?></p>
                <p><?= $produtoMaisVendido['total_vendido'] ?> unidades vendidas</p>
            <?php else: ?>
                <p>Nenhum produto vendido ainda.</p>
            <?php endif; ?>
        </section>
        <section class="visao-geral-cartao visao-geral-agendamentos">
            <h2>Agendamentos</h2>
            <section class="visao-geral-lista">
                <section>
                    <p>Hoje</p>
                    <p class="visao-geral-dado"><?= $agendamentosHoje ?></p>
                </section>
                <section>
                    <p>Esta semana</p>
                    <p class="visao-geral-dado"><?= $agendamentosSemana ?></p>
                </section>
            </section>
        </section>
        <section class="visao-geral-cartao visao-geral-venda">
            <h2>Última Venda</h2>
            <?php if ($ultimaVendaArray): ?>
                <p class="visao-geral-valor">R$ <?= number_format($ultimaVendaArray['valor_total'], 2, ',', '.') ?></p>
                <section class="visao-geral-detalhes">
                    <section><p>Cliente:</p><p class="visao-geral-dado"><?= $ultimaVendaArray['username'] ?></p></section>
                    <section><p>Data:</p><p class="visao-geral-dado"><?= $ultimaVendaArray['data_compra'] ?></p></section>
                </section>
            <?php else: ?>
                <p>Nenhuma venda realizada ainda.</p>
            <?php endif; ?>
        </section>
    </section>
</section>
