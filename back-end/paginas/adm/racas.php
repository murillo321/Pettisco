<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idUser = $_SESSION['id_user'] ?? null;

    require_once(__DIR__ . '/../../funcoes/conexao.php');
    require_once('../../funcoes/funcoesadm.php');

    verificaradm($pdo, $idUser);

    if(isset($_POST['cadastrar_raca'])){
        $nome_raca = $_POST['nome_raca'];
        $id_especie = $_POST['id_especie'];
        $id_porte = $_POST['id_porte'];

        if(empty($nome_raca) || empty($id_especie) || empty($id_porte)){
            echo '<script>alert("Preencha todos os campos!")</script>';
            exit;
        }
        
        try{
            $insert = "insert into raca (nome_raca,id_especie,id_porte) values (:nome, :id_especie, :id_porte);";
            $stmt = $pdo->prepare($insert);
            $stmt->execute([
                ':nome' => $nome_raca,
                ':id_especie' => $id_especie,
                ':id_porte' => $id_porte
            ]);

            header('Location: adm.php?aba=racas');

        } catch (PDOException $e){
            echo 'Erro ao inserir: '. $e->getMessage();
        }
    }

    if(isset($_POST['excluir_raca'])){
        $id_raca = $_POST['id_raca'];
        try{
            $excluir = "delete from raca where id_raca = :id_raca;";
            $stmt = $pdo->prepare($excluir);
            $stmt->execute([':id_raca' => $id_raca]);

            header('Location: adm.php?aba=racas');

        } catch (PDOException $e){
            echo 'Erro ao excluir: '.$e->getMessage();
        }
    }

    if(isset($_POST['editar'])){
        $id_raca = $_POST['id_raca'];
        $novo_nome_raca = $_POST['novo_nome'];
        $novo_id_especie = $_POST['novo_id_especie'];
        $novo_id_porte = $_POST['novo_id_porte'];

        try{
            $select_raca = "select * from raca where id_raca = :id_raca;";
            $stmt = $pdo->prepare($select_raca);
            $stmt->execute([':id_raca' => $id_raca]);
            $dados_raca = $stmt->fetch();
        } catch (PDOException $e){
            echo 'Erro ao consultar: '. $e->getMessage();
        }

        if(empty($novo_nome_raca)){
            $novo_nome_raca = $dados_raca['nome_raca'];
        }

        if(empty($novo_id_especie)){
            $novo_id_especie = $dados_raca['id_especie'];
        }

        if(empty($novo_id_porte)){
            $novo_id_porte = $dados_raca['id_porte'];
        }

        try{
            $atualizar = 'update raca set nome_raca = :nome, id_especie = :id_especie, id_porte = :id_porte where id_raca = :id_raca;';
            $stmt = $pdo->prepare($atualizar);
            $stmt->execute([
                ':nome' => $novo_nome_raca,
                ':id_especie' => $novo_id_especie,
                ':id_porte' => $novo_id_porte,
                ':id_raca' => $id_raca
            ]);
            header('Location: adm.php?aba=racas');
        } catch (PDOException $e){
            echo 'Erro ao atualizar: '. $e->getMessage();
        }
    }

    //Início parte de Espécie

    if(isset($_POST['cadastrar_especie'])){
        $nome_especie = $_POST['nome_especie'];

        if(empty($nome_especie)){
            echo '<script>alert("Preencha todos os campos!")</script>';
            exit;
        }
        
        try{
            $insert = "insert into especie (nome_especie) values (:nome);";
            $stmt = $pdo->prepare($insert);
            $stmt->execute([':nome' => $nome_especie]);

            header('Location: adm.php?aba=racas');

        } catch (PDOException $e){
            echo 'Erro ao inserir: '. $e->getMessage();
        }
    }

    if(isset($_POST['excluir_especie'])){
        $id_especie = $_POST['id_especie'];
        //fazer on delete cascade
        try{
            $excluir = "delete from especie where id_especie = :id_especie;";
            $stmt = $pdo->prepare($excluir);
            $stmt->execute([':id_especie' => $id_especie]);

            header('Location: adm.php?aba=racas');

        } catch (PDOException $e){
            echo 'Erro ao excluir: '.$e->getMessage();
        }
    }

    if(isset($_POST['editar_especie'])){
        $id_especie = $_POST['id_especie'];
        $novo_nome_especie = $_POST['novo_nome_especie'];

        try {
            $busca_especie = 'select nome_especie from especie where id_especie = :id_especie;';
            $stmt = $pdo->prepare($busca_especie);
            $stmt->execute([':id_especie' => $id_especie]);
            $dados_especie = $stmt->fetch(); 
        } catch (PDOException $e){
            echo 'Erro ao consultar: ' . $e->getMessage();
        }

        if(empty($novo_nome_especie)){
            $novo_nome_especie = $dados_especie['nome_especie'];
        }

        try {
            $atualizar = 'update especie set nome_especie = :nome_especie where id_especie = :id_especie;';
            $stmt = $pdo->prepare($atualizar);
            $stmt->execute([
              ':nome_especie' => $novo_nome_especie,
              ':id_especie' => $id_especie
            ]);

            header('Location: adm.php?aba=racas');
        } catch(PDOException $e){
            echo 'Erro ao atualizar: ' . $e->getMessage();
        }
    }

    try{
        $select_racas = "select r.*, e.nome_especie, p.nome_porte from raca r inner join especie e on r.id_especie = e.id_especie inner join porte p on r.id_porte = p.id_porte order by id_raca;";
        $stmt = $pdo->prepare($select_racas);
        $stmt->execute();
        $racas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $qntd_racas = count($racas);

        $select_especie = 'select * from especie order by id_especie;';
        $stmt = $pdo->prepare($select_especie);
        $stmt->execute();
        $especies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $qntd_especies = count($especies);

        $select_porte = 'select * from porte order by id_porte;';
        $stmt = $pdo->prepare($select_porte);
        $stmt->execute();
        $portes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e){
        echo 'Erro ao consultar: '. $e->getMessage();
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
    <title>Pettisco - Raças e Espécies</title>
    <style>
        .abrirEditarRaca {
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

        .abrirEditarRaca:hover {
            background-color: #185563;
        }

        .abrirEditarEspecie {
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

        .abrirEditarEspecie:hover {
            background-color: #185563;
        }
    </style>
</head>
<body>
    <header class="titulo-admin">
        <h1>Central de Raças e Espécies</h1>
    </header>
    <main>
        <section class="acoes-admin">
            <button id="abrirModal" class="btn-cadastrar">Cadastrar Raça +</button>
        </section>
        <p class="quantidade-admin">
            <?= htmlspecialchars($qntd_racas) ?> Raças cadastradas
        </p>
        <dialog id="modal" class="modal-admin">
            <button id="fecharModal" class="fechar-modal">X</button>
            <h2>Cadastre uma raça:</h2>
            <form action="#" method="POST" class="form-admin">
                <label for="nome_raca">Digite o nome:</label><br>
                <input type="text" id="nome_raca" name="nome_raca" required><br>

                <label for="especie">Espécie do animal:</label><br>
                <select name="id_especie" id="especie" required>
                    <option value="">Selecione uma espécie</option>
                    <?php foreach ($especies as $especie): ?>
                        <option value="<?= $especie['id_especie'] ?>">
                            <?= htmlspecialchars($especie['nome_especie']) ?>
                        </option>
                    <?php endforeach; ?>
                </select><br>

                <label for="porte">Porte do animal:</label><br>
                <select name="id_porte" id="porte" required>
                    <option value="">Selecione um porte</option>
                    <?php foreach ($portes as $porte): ?>
                        <option value="<?= $porte['id_porte'] ?>">
                            <?= htmlspecialchars($porte['nome_porte']) ?>
                        </option>
                    <?php endforeach; ?>
                </select><br><br>

                <input type="submit" name="cadastrar_raca" value="Cadastrar">
            </form>
        </dialog>

        <section class="tabela-container">
            <table class="tabela-admin">
                <h3>Raças:</h3>
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Raça</td>
                        <td>Espécie</td>
                        <td>Porte</td>
                        <td>Excluir</td>
                        <td>Editar</td>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php foreach ($racas as $raca): ?>
                        <tr>
                            <td> <?= htmlspecialchars($raca['id_raca']) ?> </td>
                            <td> <?= htmlspecialchars($raca['nome_raca']) ?> </td>
                            <td> <?= htmlspecialchars($raca['nome_especie']) ?> </td>
                            <td> <?= htmlspecialchars($raca['nome_porte']) ?> </td>
                            <td>
                                <form action="#" method="POST">
                                    <input type="hidden" name="id_raca" value="<?= $raca['id_raca'] ?>">
                                    <button type="submit" name="excluir_raca" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="abrirEditarRaca"
                                    data-idRaca ="<?= htmlspecialchars($raca['id_raca']) ?>"
                                    data-nomeRaca="<?= htmlspecialchars($raca['nome_raca']) ?>"
                                    data-idEspecie ="<?= htmlspecialchars($raca['id_especie']) ?>"
                                    data-idPorte ="<?= htmlspecialchars($raca['id_porte']) ?>">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </section>

        <section>
            <dialog id="modalEditarRaca" class="modal-admin">
                <button type="button" id="fecharEditarRaca" class="fechar-modal">X</button>
                <h2>Edite a raça:</h2>
                <form action="#" method="POST" class="form-admin">
                    <input type="hidden" id="editarIdRaca" name="id_raca">

                    <label for="nome">Digite o nome:</label><br>
                    <input type="text" id="editarNomeRaca" name="novo_nome" required>

                    <label for="editarSelectEspecie">Espécie do animal:</label>
                    <select name="novo_id_especie" id="editarSelectEspecie" required>
                        <option value="">Selecione uma espécie</option>
                        <?php foreach ($especies as $especie): ?>
                            <option value="<?= $especie['id_especie'] ?>">
                                <?= htmlspecialchars($especie['nome_especie']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="porte">Porte do animal:</label><br>
                    <select name="novo_id_porte" id="editarPorte" required>
                        <option value="">Selecione um porte</option>
                        <?php foreach ($portes as $porte): ?>
                            <option value="<?= $porte['id_porte'] ?>">
                                <?= htmlspecialchars($porte['nome_porte']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input type="submit" name="editar" value="Salvar">
                </form>
            </dialog>
        </section>

                        <!--Inicio parte da especie-->
        <section class="acoes-admin">
            <button id="abrirCadastroEspecie" class="btn-cadastrar">Cadastrar Espécie +</button>
        </section>
        <p class="quantidade-admin">
            <?= htmlspecialchars($qntd_especies)?> Espécies cadastradas
        </p>
        <dialog id="cadastroEspecie" class="modal-admin">
            <button id="fecharCadastroEspecie" class="fechar-modal">X</button>
            <h2>Cadastre uma espécie:</h2>
            <form action="#" method="POST" class="form-admin">
                <label for="nome_especie">Digite o nome:</label>
                <input type="text" id="nome_especie" name="nome_especie" required>

                <input type="submit" name="cadastrar_especie" value="Cadastrar">
            </form>
        </dialog>

        <section class="tabela-container">
            <table class="tabela-admin">
                <h3>Espécies:</h3>
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Espécie</td>
                        <td>Excluir</td>
                        <td>Editar</td>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php foreach ($especies as $especie): ?>
                        <tr>
                            <td> <?= htmlspecialchars($especie['id_especie']) ?> </td>
                            <td> <?= htmlspecialchars($especie['nome_especie']) ?> </td>
                            <td>
                                <form action="#" method="POST">
                                    <input type="hidden" name="id_especie" value="<?= $especie['id_especie'] ?>">
                                    <button type="submit" name="excluir_especie" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="abrirEditarEspecie"
                                    data-id-especie ="<?= htmlspecialchars($especie['id_especie']) ?>"
                                    data-nome-especie ="<?= htmlspecialchars($especie['nome_especie']) ?>">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </section>
        
        <section>
            <dialog id="editarEspecie" class="modal-admin">
                <button id="fecharEditarEspecie" class="fechar-modal">X</button>
                <h2>Edite a espécie:</h2>
                <form action="#" method="POST" class="form-admin">
                    <input type="hidden" id="editarIdEspecie" name="id_especie">

                    <label for="editarNomeEspecie">Digite o nome:</label>
                    <input type="text" id="editarNomeEspecie" name="novo_nome_especie" required>

                    <input type="submit" name="editar_especie" value="Salvar">
                </form>
            </dialog>
        </section>
    </main>
    <script>
        lucide.createIcons();

        const btnAbrirCadastroEspecie = document.getElementById('abrirCadastroEspecie');
        const cadastroEspecie = document.getElementById('cadastroEspecie');
        const btnFecharCadastroEspecie = document.getElementById('fecharCadastroEspecie');

        btnAbrirCadastroEspecie.addEventListener('click', () => cadastroEspecie.showModal());
        btnFecharCadastroEspecie.addEventListener('click', () => cadastroEspecie.close());

        const modalEditarEspecie = document.getElementById('editarEspecie');
        const btnFecharEditarEspecie = document.getElementById('fecharEditarEspecie');

        document.querySelectorAll('.abrirEditarEspecie').forEach(btn => {
            btn.addEventListener('click', () => {
                console.log('Botão de editar espécie clicado!');
                console.log(btn.dataset.idEspecie);
                console.log(btn.dataset.nomeEspecie);

                document.getElementById('editarIdEspecie').value = btn.dataset.idEspecie;
                document.getElementById('editarNomeEspecie').value = btn.dataset.nomeEspecie;
                modalEditarEspecie.showModal();
            });
        });

        btnFecharEditarEspecie.addEventListener('click', () => {modalEditarEspecie.close()});

        const modalEditarRaca = document.getElementById('modalEditarRaca');
        const btnFecharEditarRaca = document.getElementById('fecharEditarRaca');

        document.querySelectorAll('.abrirEditarRaca').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('editarIdRaca').value = btn.dataset.idraca;
                document.getElementById('editarNomeRaca').value = btn.dataset.nomeraca;
                document.getElementById('editarSelectEspecie').value = btn.dataset.idespecie;
                document.getElementById('editarPorte').value = btn.dataset.idporte;
                modalEditarRaca.showModal();
            });
        });

        btnFecharEditarRaca.addEventListener('click', () => modalEditarRaca.close());
    </script>
    <script src="../../../front-end/js/abrir-modais.js"></script>
</body>
</html>