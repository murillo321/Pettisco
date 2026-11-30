<?php 
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idUser = $_SESSION['id_user'] ?? null;

    require_once(__DIR__ . '/../../funcoes/conexao.php');
    require_once('../../funcoes/funcoesadm.php');

    verificaradm($pdo, $idUser);

    $select_servicos = "select * from servico order by id_servico;";
    $stmt = $pdo->prepare($select_servicos);
    $stmt->execute();
    $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $select_porte = "select * from porte order by id_porte;";
    $stmt = $pdo->prepare($select_porte);
    $stmt->execute();
    $portes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $select_valor_servico = "select vs.id,vs.valor,s.nome_servico,p.nome_porte, vs.id_porte, vs.id_servico
    from valor_servico vs inner join servico s on vs.id_servico = s.id_servico
    inner join porte p on vs.id_porte = p.id_porte order by s.nome_servico, p.id_porte;";
    $stmt = $pdo->prepare($select_valor_servico);
    $stmt->execute();
    $valores_servico = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $qntd_valores = count($valores_servico);

    if(isset($_POST['cadastrar_valor'])){
        $servico = $_POST['id_servico'];
        $porte = $_POST['id_porte'];
        $valor = $_POST['valor'];

        if(empty($servico) || empty($porte) || empty($valor)){
            echo '<script>alert("Preencha todos os campos!")</script>';
            echo '<script>window.location.href = "servicos_geral.php"</script>';
        }

        try{
            $insert = "insert into valor_servico (id_servico,id_porte,valor) values (:id_servico,:id_porte,:valor);";
            $stmt = $pdo->prepare($insert);
            $stmt->execute([
                ':id_servico' => $servico,
                ':id_porte' => $porte,
                ':valor' => $valor
            ]);

            echo '<script>window.location.href = "servicos_geral.php"</script>';
        } catch (PDOException $e){
            echo 'Erro ao inserir: ' . $e->getMessage();
        }
    }

    if(isset($_POST['excluir_valor_servico'])){
        $id_valor_servico = $_POST['id_valor_servico'];

        try{
            $deletar = "delete from valor_servico where id = :id_valor_servico;";
            $stmt = $pdo->prepare($deletar);
            $stmt->execute([':id_valor_servico' => $id_valor_servico]);

            echo '<script>window.location.href = "servicos_geral.php"</script>';
        } catch (PDOException $e){
            echo 'Erro ao excluir: ' . $e->getMessage();
        }
    }

    if(isset($_POST['editar_valor'])){
        $id = $_POST['id_valor_servico'];
        $novo_servico = $_POST['id_novo_servico'];
        $novo_porte = $_POST['id_novo_porte'];
        $novo_valor = $_POST['novo_valor'];

        $select_valor = "select * from valor_servico where id = :id;";
        $stmt  = $pdo->prepare($select_valor);
        $stmt->execute([':id' => $id]);
        $valor_servico = $stmt->fetch();

        if(empty($novo_servico)){
            $novo_servico = $valor_servico['id_servico'];
        }

        if(empty($novo_porte)){
            $novo_porte = $valor_servico['id_porte'];
        }
        
        if(empty($novo_valor)){
            $novo_valor = $valor_servico['valor'];
        }

        try{
            $atualizar = "update valor_servico set id_servico = :id_servico, id_porte = :id_porte, valor = :valor where id = :id;";
            $stmt = $pdo->prepare($atualizar);
            $stmt->execute([
                ':id_servico' => $novo_servico,
                ':id_porte' => $novo_porte,
                ':valor' => $novo_valor,
                ':id' => $id
            ]);

            echo '<script>window.location.href = "servicos_geral.php"</script>';
        } catch (PDOException $e){
            echo 'Erro ao atualizar: ' . $e->getMessage();
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/adm.css">
    <link rel="shortcut icon" href="../../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <title>Petisco - Valor dos Serviços</title>
    <style>
        .abrirEditarValorServico {
            border: none;
            border-radius: 7px;
            padding: 8px 13px;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            background-color: var(--azul);
        }

        .abrirEditarValorServico:hover {
            background-color: #185563;
        }
    </style>
</head>
<body>
    <main>
        <section class="acoes-admin">
            <button id="abrirCadastroValor" class="btn-cadastrar" >Cadastrar Valor de Serviços +</button>
        </section>
        <p class="quantidade-admin">
            <?= htmlspecialchars($qntd_valores) ?> Valores cadastrados
        </p>
        <section>
            <dialog id="cadastrarValor" class="modal-admin">
                <button id="fecharCadastroValor" class="fechar-modal">x</button>

                <h2>Cadastre o valor do serviço de acordo com o porte:</h2>

                    <form action="#" method="POST" class="form-admin">
                        <select name="id_servico">
                            <option value="">Selecione um serviço</option>
                            <?php foreach($servicos as $servico): ?>
                                <option value="<?= $servico['id_servico'] ?>">
                                    <?= $servico['nome_servico'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="id_porte">
                            <option value="">Selecione um porte</option>
                            <?php foreach($portes as $porte): ?>
                                <option value="<?= $porte['id_porte'] ?>">
                                    <?= $porte['nome_porte'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label for="valor">Digite o preço:</label><br>
                        <input type="number" step="0.01" id="valor" name="valor">

                        <input type="submit" name="cadastrar_valor" value="Cadastrar">
                    </form>
                </dialog>
        </section>

        <section class="tabela-container">
            <table class="tabela-admin">
                <h3>Valor dos Serviços:</h3>
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Serviço</td>
                        <td>Porte</td>
                        <td>Valor</td>
                        <td>Excluir</td>
                        <td>Editar</td>
                    </tr>
                </thead>
                <tbody>
                        
                <?php foreach ($valores_servico as $valor_servico): ?>
                    <tr>
                        <td> <?= htmlspecialchars($valor_servico['id']) ?> </td>
                        <td> <?= htmlspecialchars($valor_servico['nome_servico']) ?> </td>
                        <td> <?= htmlspecialchars($valor_servico['nome_porte']) ?> </td>
                        <td>R$ <?= number_format($valor_servico['valor'], 2, ',', '.') ?> </td>
                        <td>
                            <form action="#" method="POST">
                                <input type="hidden" name="id_valor_servico" value="<?= $valor_servico['id'] ?>">
                                <button type="submit" name="excluir_valor_servico" class="btn-excluir">Excluir</button>
                            </form>
                        </td>
                        <td>
                            <button type="button" class="abrirEditarValorServico"
                                data-id-valor-servico ="<?= htmlspecialchars($valor_servico['id']) ?>"
                                data-id-servico ="<?= htmlspecialchars($valor_servico['id_servico']) ?>"
                                data-id-porte ="<?= htmlspecialchars($valor_servico['id_porte'])?>"
                                data-valor="<?= htmlspecialchars($valor_servico['valor']) ?>">
                                Editar
                            </button>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>        
        </section>

        <section>
                <dialog id="editarValorServico" class="modal-admin">
                    <button type="button" id="fecharEditarValorServico" class="fechar-modal">x</button>

                    <h2>Edite o valor do serviço aqui:</h2>

                    <form action="#" method="POST" class="form-admin">
                        <input type="hidden" name="id_valor_servico" id="editarId">

                        <select name="id_novo_servico" id="editarServico">
                            <option value="">Selecione um serviço</option>
                            <?php foreach($servicos as $servico): ?>
                                <option value="<?= $servico['id_servico'] ?>">
                                    <?= $servico['nome_servico'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>

                        <select name="id_novo_porte" id="editarPorte">
                            <option value="">Selecione um porte</option>
                            <?php foreach($portes as $porte): ?>
                                <option value="<?= $porte['id_porte'] ?>">
                                    <?= $porte['nome_porte'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>

                        <label for="editarValor">Digite o preço:</label>
                        <input type="number" step="0.01" id="editarValor" name="novo_valor">

                        <input type="submit" name="editar_valor" value="Salvar">
                    </form>
            </dialog>
        </section>
    </main>
    <script>
        const btnAbrirCadastroValor = document.getElementById('abrirCadastroValor');
        const cadastrarValor = document.getElementById('cadastrarValor');
        const btnFecharCadastroValor = document.getElementById('fecharCadastroValor');
        btnAbrirCadastroValor.addEventListener('click', () => cadastrarValor.showModal());
        btnFecharCadastroValor.addEventListener('click', () => cadastrarValor.close());

        const modalEditarValor = document.getElementById('editarValorServico');
        const btnFecharEditarValor = document.getElementById('fecharEditarValorServico');

        document.querySelectorAll('.abrirEditarValorServico').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('editarId').value = btn.dataset.idValorServico
                document.getElementById('editarServico').value = btn.dataset.idServico;
                document.getElementById('editarPorte').value = btn.dataset.idPorte;
                document.getElementById('editarValor').value = btn.dataset.valor;

                modalEditarValor.showModal();
            });
        });

        btnFecharEditarValor.addEventListener('click', () => modalEditarValor.close());
    </script>
    <script src="../../../front-end/js/abrir-modais.js"></script>
</body>
</html>