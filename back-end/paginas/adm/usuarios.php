<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $idUser = $_SESSION['id_user'] ?? null;

    require_once(__DIR__ . '/../../funcoes/conexao.php');
    require_once('../../funcoes/funcoesadm.php');

    verificaradm($pdo, $idUser);

    if(isset($_POST['cadastrar'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $cpf = $_POST['cpf'];

        $cpf = preg_replace('/[^0-9]/is', '', $cpf);
        $cpfFormatado = '';
        for ($i = 0; $i < strlen($cpf); $i++) {
            $cpfFormatado .= $cpf[$i];

            if ($i === 2 || $i === 5) {
                $cpfFormatado .= '.';
            } elseif ($i === 8) {
                $cpfFormatado .= '-';
            }
        }

        $senha = $_POST['senha'];

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        if(empty($nome) || empty($email) || empty($cpf) || empty($email) || empty($senha)){
            echo '<script>alert("Preencha todos os campos!")</script>';
            exit;
        }
        
        try{
            $insert = "insert into user (username,email,cpf,senha) values (:nome, :email, :cpf, :senha);";
            $stmt = $pdo->prepare($insert);
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':cpf' => $cpf,
                ':senha' => $senha_hash
            ]);

            header('Location: adm.php?aba=usuarios');

        } catch (PDOException $e){
            echo 'Erro ao inserir: '. $e->getMessage();
        }
    }

    if(isset($_POST['excluir'])){
        $idUser = $_POST['id_user'];

        try{
            $excluir = "delete from user where id_user = :id_user;";
            $stmt = $pdo->prepare($excluir);
            $stmt->execute([':id_user' => $idUser]);

            header('Location: adm.php?aba=usuarios');

        } catch (PDOException $e){
            echo 'Erro ao excluir: '.$e->getMessage();
        }
    }

    if(isset($_POST['editar'])){
        $idUser = $_POST['id_user'];
        $novo_nome = $_POST['novo_nome'];
        $novo_email = $_POST['novo_email'];
        $nova_senha = $_POST['nova_senha'];

        try{
            $select_user = "select * from user where id_user = :id_user;";
            $stmt = $pdo->prepare($select_user);
            $stmt->execute([':id_user' => $idUser]);
            $dados_user = $stmt->fetch();
        } catch (PDOException $e){
            echo 'Erro ao consultar: '. $e->getMessage();
        }

        if(empty($novo_nome)){
            $novo_nome = $dados_user['username'];
        }

        if(empty($novo_email)){
            $novo_email = $dados_user['email'];
        }

        if (!empty($nova_senha)) {
            $senhaValida =
                strlen($nova_senha) >= 8 &&
                preg_match('/[A-Z]/', $nova_senha) &&
                preg_match('/[0-9]/', $nova_senha) &&
                preg_match('/[^a-zA-Z0-9]/', $nova_senha);

            if (!$senhaValida) {
                echo "<script>alert('A senha não atende aos requisitos!');</script>";
                exit;
            }
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
        } else {
            $senha_hash = $dados_user['senha'];
        }

        try{
            $atualizar = 'update user set username = :nome, email = :email, senha = :senha where id_user = :id_user;';
            $stmt = $pdo->prepare($atualizar);
            $stmt->execute([
                ':nome' => $novo_nome,
                ':email' => $novo_email,
                ':senha' => $senha_hash,
                ':id_user' => $idUser
            ]);
            header('Location: adm.php?aba=usuarios');
        } catch (PDOException $e){
            echo 'Erro ao atualizar: '. $e->getMessage();
        }
    }

    try{
        $select_users = 'select * from user order by id_user;';
        $stmt = $pdo->prepare($select_users);
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $qntd_users = count($usuarios);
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
    <title>Pettisco - Usuários</title>
    <style>
        .img-user{
            border-radius: 100%;
        }
    </style>
</head>
<body>
    <header class="titulo-admin">
        <h1>Central de Usuários</h1>
    </header>
    <main>
        <section class="acoes-admin">
            <button id="abrirModal" class="btn-cadastrar">Cadastrar Usuário +</button>
        </section>
        <p class="quantidade-admin">
            <?= $qntd_users ?> Usuários cadastrados
        </p>
        <dialog id="modal" class="modal-admin">
            <button id="fecharModal" class="fechar-modal">X</button>
            <h2>Cadastre um usuário</h2>
            <form action="#" method="POST" id="formCadastro" class="form-admin">
                <label for="nome">Digite um nome:</label>
                <input type="text" id="nome" name="nome" required>
                <label for="email">Digite o email:</label>
                <input type="email" id="email" name="email" required>
                <label for="cpf">Digite o CPF:</label>
                <input type="text" id="cpf" name="cpf" maxlength="14" required>
                <label for="senha">Digite a senha:</label>
                <input type="password" id="senha" name="senha" minlength="8" placeholder="Mínimo de 8 caracteres" required>
               
                <p>Sua senha deve conter:</p>
                    <ul class="rules" id="rules">
                        <li id="quantidade">8+ caracteres</li>
                        <li id="maiuscula">Uma letra maiúscula</li>
                        <li id="numeros">Um número</li>
                        <li id="especiais">Um caractere especial</li>
                    </ul>

                <label for="confirmarSenhaCadastro">Confirmar senha:</label>
                <input type="password" id="confirmarSenhaCadastro" placeholder="Digite novamente sua senha">
                <p id="alertaSenhaCadastro"></p>

                <input type="submit" name="cadastrar" value="Cadastrar">
            </form>
        </dialog>
        <br>
        <section class="tabela-container">
            <table class="tabela-admin">
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Foto</td>
                        <td>Nome</td>
                        <td>Email</td>
                        <td>CPF</td>
                        <td>Excluir</td>
                        <td>Editar</td>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td> <?= htmlspecialchars($usuario['id_user']) ?> </td>
                            <td>
                                <?php if($usuario['foto_url'] == null): ?>
                                    <img class="img-user" src="../../../front-end/img/perfil/usuario/usuario-sem-foto.png">
                                <?php else:?>
                                    <img class="img-user" src="../../../front-end/<?= htmlspecialchars($usuario['foto_url']) ?>" alt="Foto do usuario <?= $usuario['username'] ?>">
                                <?php endif; ?>
                            </td>
                            <td> <?= htmlspecialchars($usuario['username']) ?> </td>
                            <td> <?= htmlspecialchars($usuario['email']) ?> </td>
                            <td> <?= htmlspecialchars($usuario['cpf']) ?> </td>
                            <td>
                                <form action="#" method="POST">
                                    <input type="hidden" name="id_user" value="<?= $usuario['id_user'] ?>">
                                    <button type="submit" name="excluir" class="btn-excluir">Excluir</button>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="abrirEditar"
                                    data-id="<?= htmlspecialchars($usuario['id_user']) ?>"
                                    data-nome="<?= htmlspecialchars($usuario['username']) ?>"
                                    data-email="<?= htmlspecialchars($usuario['email']) ?>">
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
                <button type="button" id="fecharEditar" class="fechar-modal">X</button>
                <h2>Editar usuário</h2>
                <form action="" method="POST" id="formEditar" class="form-admin">
                    <input type="hidden" name="id_user" id="editarId">

                    <label for="editarNome">Nome:</label><br>
                    <input type="text" id="editarNome" name="novo_nome" required><br>

                    <label for="editarEmail">Email:</label><br>
                    <input type="email" id="editarEmail" name="novo_email" required><br>

                    <label for="editarSenha">Nova senha:</label><br>
                    <input type="password" id="editarSenha" minlength="8" placeholder="Mínimo de 8 caracteres" name="nova_senha"><br>

                    <p>Sua senha deve conter:</p>
                        <ul class="rules" id="rules">
                            <li id="quantidade">8+ caracteres</li>
                            <li id="maiuscula">Uma letra maiúscula</li>
                            <li id="numeros">Um número</li>
                            <li id="especiais">Um caractere especial</li>
                        </ul>

                    <label for="confirmarSenhaEdicao">Confirmar nova senha:</label><br>
                    <input type="password" id="confirmarSenhaEdicao" placeholder="Digite novamente sua senha"><br>
                    <p id="alertaSenhaEdicao"></p>

                    <input type="submit" name="editar" value="Salvar">
                </form>
            </dialog>
        </section>
        
    </main>
    <script>
        lucide.createIcons();

        function configurarValidacaoSenha(formId, senhaId, confirmarId, alertaId, obrigatoria) {

            const formulario = document.getElementById(formId);
            const senha = document.getElementById(senhaId);
            const confirmarSenha = document.getElementById(confirmarId);
            const alerta = document.getElementById(alertaId);

            function validarSenha() {
                const valor = senha.value;
                const confirmacao = confirmarSenha.value;
                if (!obrigatoria && valor === '' && confirmacao === '') {
                    alerta.textContent = '';
                    return true;
                }

                const temMaiuscula = /[A-Z]/.test(valor);
                const temNumero = /[0-9]/.test(valor);
                const temEspecial = /[^a-zA-Z0-9]/.test(valor);

                const senhaValida =
                    valor.length >= 8 &&
                    temMaiuscula &&
                    temNumero &&
                    temEspecial;

                if (!senhaValida) {
                    alerta.textContent = 'A senha precisa ter 8 caracteres, uma letra maiúscula, um número e um caractere especial.';
                    alerta.style.color = 'red';
                    return false;
                }

                if (valor !== confirmacao) {
                    alerta.textContent = 'As senhas não coincidem.';
                    alerta.style.color = 'red';
                    return false;
                }

                alerta.textContent = 'Senha válida!';
                alerta.style.color = 'green';
                return true;
            }

            senha.addEventListener('input', validarSenha);
            confirmarSenha.addEventListener('input', validarSenha);
            formulario.addEventListener('submit', function(event) {
                if (!validarSenha()) {
                    event.preventDefault();
                }
            });
        }

        // cadastro
        configurarValidacaoSenha(
            'formCadastro',
            'senha',
            'confirmarSenhaCadastro',
            'alertaSenhaCadastro',
            true
        );

            // edição
        configurarValidacaoSenha(
            'formEditar',
            'editarSenha',
            'confirmarSenhaEdicao',
            'alertaSenhaEdicao',
            false
        );
    </script>
    <script src="../../../front-end/js/abrir-modais.js"></script>
    <script src="../../../front-end/js/validar-cpf.js"></script>
</body>
</html>