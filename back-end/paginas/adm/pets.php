<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idAdmin = $_SESSION['id_user'] ?? null;

    require_once(__DIR__ . '/../../funcoes/conexao.php');
    require_once('../../funcoes/funcoesadm.php');

    verificaradm($pdo, $idAdmin);

    $select_pets = "select p.*, u.username, u.email,e.nome_especie,
    r.nome_raca from pet p left join especie e on p.id_especie = e.id_especie
    left join raca r on p.id_raca = r.id_raca 
    left join user u on p.id_user = u.id_user;";
    $stmt = $pdo->prepare($select_pets);
    $stmt->execute();
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $qntd_pets = count($pets);

    $select_especies = "select * from especie order by nome_especie;";
    $stmt = $pdo->prepare($select_especies);
    $stmt->execute();
    $especies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $select_racas = "select * from raca order by nome_raca;";
    $stmt = $pdo->prepare($select_racas);
    $stmt->execute();
    $racas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $select_user = "select id_user, username from user;";
    $stmt = $pdo->prepare($select_user);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['cadastrar_pet'])){
        $nome = $_POST['nome_pet'];
        $idUser = $_POST['dono_pet'];
        $especie = $_POST['especie_pet'];
        $raca = !empty($_POST['raca_pet']) ? $_POST['raca_pet'] : null;
        $peso = $_POST['peso_pet']; 

        $foto_pet = null;
        $caminho_foto_pet = null;

        try{
            if (isset($_FILES['foto_pet']) && $_FILES['foto_pet']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto_pet']['error'] !== UPLOAD_ERR_OK) {
                    echo '<script>alert("Erro no envio da imagem!")</script>';
                    exit;
                }

                $tiposPermitidos = ['image/jpeg' => 'jpg','image/png' => 'png','image/webp' => 'webp'];
                $tipoImagem = mime_content_type($_FILES['foto_pet']['tmp_name']);

                if (!isset($tiposPermitidos[$tipoImagem])) {
                    echo "<script>alert('Formato de imagem inválido!');</script>";
                    exit;
                }

                $extensao = $tiposPermitidos[$tipoImagem];
                $nomeImagem = 'foto_pet_' . $nome . '_user_' . $idAdmin . '.' . $extensao;

                $pastaDestino = __DIR__ . '/../../../front-end/img/perfil/pet/';

                if (move_uploaded_file($_FILES['foto_pet']['tmp_name'],$pastaDestino . $nomeImagem)) {
                    $img_url = 'img/perfil/pet/' . $nomeImagem;
                } else {
                    echo '<script>alert("Erro ao salvar a imagem!");</script>';
                    exit;
                }

                $caminho_foto_pet = $pastaDestino . $nomeImagem;
                $foto_pet = 'img/perfil/pet/' . $nomeImagem;
            }

            $foto_pet_url = $foto_pet;

        } catch (PDOException $e){
            echo 'Erro ao receber imagem: '. $e->getMessage();
        }

        if(empty($nome) || empty($peso)){
            echo '<script>alert("Preencha todos os campos!")</script>';
            exit;
        }

        try{
            $insert = "insert into pet (id_user,nome,id_especie,id_raca,foto_pet_url,peso) values (:id_user, :nome, :id_especie, :id_raca, :foto_pet_url, :peso);";
            $stmt = $pdo->prepare($insert);
            $stmt->execute([
                ':id_user' => $idUser,
                ':nome' => $nome,
                ':id_especie' => $especie,
                ':id_raca' => $raca,
                ':foto_pet_url' => $foto_pet_url,
                ':peso' => $peso
            ]);

            header('Location: adm.php?aba=pets');

        } catch (PDOException $e){
            echo 'Erro ao inserir: '. $e->getMessage();
        }
    }

    if (isset($_POST['editar_pet'])) {
        $id_pet = $_POST['id_pet'];
        $idUser = $_POST['dono_pet'];
        $novo_nome = trim($_POST['nome_pet']);
        $nova_especie = $_POST['especie_pet'];
        $nova_raca = !empty($_POST['raca_pet']) ? $_POST['raca_pet'] : null;
        $novo_peso = !empty($_POST['peso_pet']) ? $_POST['peso_pet'] : null;

        try {
            $select_pet = "select * from pet where id_pet = :id_pet;";
            $stmt = $pdo->prepare($select_pet);
            $stmt->execute([
                ':id_pet' => $id_pet
            ]);

            $pet_atual = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pet_atual) {
                echo "<script>alert('Pet não encontrado!');</script>";
                exit;
            }

            if ($nova_raca !== null) {

                $select_raca = "select count(*) from raca where id_raca = :id_raca and id_especie = :id_especie;";
                $stmt = $pdo->prepare($select_raca);
                $stmt->execute([
                    ':id_raca' => $nova_raca,
                    ':id_especie' => $nova_especie
                ]);

                if ($stmt->fetchColumn() == 0) {
                    echo "<script>alert('Raça inválida para esta espécie!');</script>";
                    exit;
                }
            }

            $foto_url = $pet_atual['foto_pet_url'];

            if (isset($_FILES['foto_pet']) && $_FILES['foto_pet']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto_pet']['error'] !== UPLOAD_ERR_OK) {
                    echo "<script>alert('Erro no envio da imagem!');</script>";
                    exit;
                }

                $tiposPermitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $tipoImagem = mime_content_type($_FILES['foto_pet']['tmp_name']);

                if (!isset($tiposPermitidos[$tipoImagem])) {
                    echo "<script>alert('Formato de imagem inválido!');</script>";
                    exit;
                }

                $extensao = $tiposPermitidos[$tipoImagem];
                $nomeImagem = 'foto_pet_' . $id_pet. '_user_'. $idAdmin . '.' . $extensao;
                $pastaDestino = __DIR__ . '/../../../front-end/img/perfil/pet/';

                if (move_uploaded_file($_FILES['foto_pet']['tmp_name'],$pastaDestino . $nomeImagem)) {
                    $foto_url = 'img/perfil/pet/' . $nomeImagem;
                    if (!empty($pet_atual['foto_pet_url'])) {
                        $foto_antiga = __DIR__ . '/../../../front-end/' . $pet_atual['foto_pet_url'];
                        $foto_nova = $pastaDestino . $nomeImagem;

                        if (realpath($foto_antiga) !== realpath($foto_nova) && file_exists($foto_antiga)) {
                            unlink($foto_antiga);
                        }
                    }

                } else {
                    echo "<script>alert('Erro ao salvar a imagem!');</script>";
                    exit;
                }
            }

            $atualizar_pet = "update pet set id_user = :id_user, nome = :nome, id_especie = :id_especie,
                            id_raca = :id_raca, peso = :peso, foto_pet_url = :foto_pet_url
                            where id_pet = :id_pet;";
            $stmt = $pdo->prepare($atualizar_pet);
            $stmt->execute([
                ':id_user' => $idUser,
                ':nome' => $novo_nome,
                ':id_especie' => $nova_especie,
                ':id_raca' => $nova_raca,
                ':peso' => $novo_peso,
                ':foto_pet_url' => $foto_url,
                ':id_pet' => $id_pet
            ]);
            header('Location: adm.php?aba=pets');
            exit;
        } catch (PDOException $e) {
            echo 'Erro ao atualizar pet: ' . $e->getMessage();
        }
    }

    if(isset($_POST['excluir_pet'])){
        $id_pet = $_POST['id_pet'];

        $select_foto_pet = "select foto_pet_url from pet where id_pet = :id_pet";
        $stmt = $pdo->prepare($select_foto_pet);
        $stmt->execute([':id_pet' => $id_pet]);
        $pet = $stmt->fetch(PDO::FETCH_ASSOC);

        try{
            $deletar = "delete from pet where id_pet = :id_pet";
            $stmt = $pdo->prepare($deletar);
            $stmt->execute([':id_pet' => $id_pet]);

            if (!empty($pet['foto_pet_url'])) {
                $caminhoImagem = __DIR__ . '/../../../front-end/' . $pet['foto_pet_url'];
                if (file_exists($caminhoImagem)) {
                    unlink($caminhoImagem);
                }
            }

            header('Location: adm.php?aba=pets');
        } catch (PDOException $e){
            echo 'Erro ao deletar: ' . $e->getMessage();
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
    <title>Pettisco - Pets</title>
    <style>
        .img-pet{
            border-radius: 100%;
        }
    </style>
</head>
<body>
    <header class="titulo-admin">
        <h1>Central de Pets</h1>
    </header>
    <main>
        <section>
            <section class="acoes-admin">
                <button type="button" class="btn-cadastrar" id="abrirModal">Cadastrar Pet +</button>
            </section>
            <p class="quantidade-admin">
                <?= htmlspecialchars($qntd_pets) ?> Pets cadastrados
            </p>
            <dialog id="modal" class="modal-admin">
                <button type="button" id="fecharModal" class="fechar-modal">x</button>
                <h2>Cadastrar Pet</h2>
                <form action="#" method="POST" enctype="multipart/form-data" class="form-admin">
                    <section class="campo-imagem">
                        <img id="previewFotoPet" src="../../../front-end/img/perfil/pet/pet-sem-foto.png" alt="Pré-visualização do pet">

                        <input type="file" name="foto_pet" id="foto_pet" accept="image/png, image/jpeg, image/webp">
                        <label for="foto_pet" class="btn-imagem">
                            <i data-lucide="image-plus"></i>
                            Selecionar imagem
                        </label>
                        <span id="nomeArquivo">Nenhuma imagem selecionada</span>
                    </section>

                    <label for="nome_pet">Nome:</label>
                    <input type="text" name="nome_pet" id="nome_pet" required>
                    <br>

                    <label for="dono_pet">Dono:</label>
                    <select name="dono_pet" id="dono_pet">
                        <option value="">Selecione o dono</option>
                            <?php foreach($usuarios as $usuario): ?>
                                <option value="<?= $usuario['id_user'] ?>">
                                    <?= htmlspecialchars($usuario['username']) ?>
                                </option>
                            <?php endforeach; ?>
                    </select>

                    <label for="especie_pet">Espécie:</label>
                    <select name="especie_pet" id="especie_pet" required>
                        <option value="">Selecione uma espécie</option>
                            <?php foreach($especies as $especie): ?>
                                <option value="<?= $especie['id_especie'] ?>">
                                    <?= htmlspecialchars($especie['nome_especie']) ?>
                                </option>
                            <?php endforeach; ?>
                    </select>

                    <label for="raca_pet">Raça:</label><br>
                    <select name="raca_pet" id="raca_pet" disabled>
                        <option value="">Selecione uma espécie primeiro</option>
                        <?php foreach($racas as $raca): ?>
                            <option value="<?= $raca['id_raca'] ?>" data-especie="<?= $raca['id_especie'] ?>">
                                <?= htmlspecialchars($raca['nome_raca']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="peso_pet">Peso (kg):</label><br>
                    <input type="number" name="peso_pet" id="peso_pet" step="0.01" min="0">

                    <input type="submit" name="cadastrar_pet" value="Cadastrar">
                </form>
            </dialog>
        </section>

        <section class="tabela-container">
            <table class="tabela-admin">
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Foto</td>
                        <td>Nome</td>
                        <td>Dono</td>
                        <td>Espécie</td>
                        <td>Raça</td>
                        <td>Peso</td>
                        <td>Excluir</td>
                        <td>Editar</td>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php foreach ($pets as $pet): 
                        if($pet['nome_especie'] == null){
                            $nome_especie = "Não informado";
                        } else{
                            $nome_especie = $pet['nome_especie'];
                        }
                        
                        if($pet['nome_raca'] == null){
                            $nome_raca = "Não informado";
                        } else{
                            $nome_raca = $pet['nome_raca'];
                        }
                    ?>
                        <tr>
                            <td> <?= htmlspecialchars($pet['id_pet']) ?> </td>
                            <td>
                                <?php if($pet['foto_pet_url'] == null): ?>
                                    <img class="img-pet" src="../../../front-end/img/perfil/pet/pet-sem-foto.png">
                                <?php else:?>
                                    <img class="img-pet" src="../../../front-end/<?= htmlspecialchars($pet['foto_pet_url']) ?>" alt="Foto do pet <?= $pet['nome'] ?>">
                                <?php endif; ?>
                            </td>
                            <td> <?= htmlspecialchars($pet['nome']) ?> </td>
                            <td> <?= htmlspecialchars($pet['username']) ?> </td>
                            <td> <?= htmlspecialchars($nome_especie) ?> </td>
                            <td> <?= htmlspecialchars($nome_raca) ?> </td>
                            <td> <?= htmlspecialchars($pet['peso'])?> Kg</td>
                            <td>
                                <form action="#" method="POST">
                                    <input type="hidden" name="id_pet" value="<?= $pet['id_pet'] ?>">
                                    <button type="submit" name="excluir_pet" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="abrirEditar"
                                    data-foto="<?= $pet['foto_pet_url'] ?? '' ?>"
                                    data-idpet="<?= $pet['id_pet'] ?>"
                                    data-iduser="<?= $pet['id_user']?>"
                                    data-nomepet="<?= $pet['nome'] ?>"
                                    data-especie="<?= $pet['id_especie'] ?>"
                                    data-raca="<?= $pet['id_raca'] ?? '' ?>"
                                    data-peso="<?= $pet['peso'] ?? '' ?>">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </section>

        <section>
            <dialog id="modalEditar" class="modal-admin">
                <button type="button" id="fecharEditar" class="fechar-modal">x</button>

                <h2>Editar Pet</h2>
                
                <form action="" method="POST" enctype="multipart/form-data" class="form-admin">
                    <input type="hidden" name="id_pet" id="editarIdPet">

                    <section class="campo-imagem">
                        <label for="editarFotoPet">
                            <?php if($pet['foto_pet_url'] == null): ?>
                                <img id="editarImagemPet" src="../../../front-end/img/perfil/pet/pet-sem-foto.png">
                            <?php else:?>
                                <img id="editarImagemPet" src="../../../front-end/<?= htmlspecialchars($pet['foto_pet_url']) ?>" alt="Foto do pet <?= $pet['nome'] ?>">
                            <?php endif; ?>
                        </label>
                        <label for="editarFotoPet" class="btn-imagem">
                            <i data-lucide="image-plus"></i>
                            Selecionar imagem
                        </label>
                        <input type="file" name="foto_pet" id="editarFotoPet" accept="image/png, image/jpeg, image/webp">
                    </section>
                    <h3 id="editarTituloPet"></h3>

                    <label for="editarNomePet">Nome:</label><br>
                    <input type="text" name="nome_pet" id="editarNomePet" required>
                    
                    <label for="editarDonoPet">Dono:</label>
                    <select name="dono_pet" id="editarDonoPet" required>
                        <option value="">Selecione o dono</option>
                        <?php foreach($usuarios as $usuario): ?>
                            <option value="<?= $usuario['id_user'] ?>">
                                <?= htmlspecialchars($usuario['username']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="editarEspeciePet">Espécie:</label>
                    <select name="especie_pet" id="editarEspeciePet" required>
                        <option value="">Selecione uma espécie</option>
                        <?php foreach($especies as $especie): ?>
                            <option value="<?= $especie['id_especie'] ?>">
                                <?= htmlspecialchars($especie['nome_especie']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="editarRacaPet">Raça:</label>
                    <select name="raca_pet" id="editarRacaPet" disabled>
                        <option value="">Selecione uma espécie primeiro</option>
                        <?php foreach($racas as $raca): ?>
                            <option value="<?= $raca['id_raca'] ?>"
                                data-especie="<?= $raca['id_especie'] ?>">
                                <?= htmlspecialchars($raca['nome_raca']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <label for="editarPesoPet">Peso (kg):</label>
                    <input type="number" name="peso_pet" id="editarPesoPet" step="0.01" min="0">

                    <input type="submit" name="editar_pet" value="Salvar alterações">
                </form>
            </dialog>
        </section>
    </main>

    <script>
        lucide.createIcons();
    </script>
    <script src="../../../front-end/js/pets_adm.js"></script>
</body>
</html>