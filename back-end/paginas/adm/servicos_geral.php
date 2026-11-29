<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once(__DIR__ . '/../../funcoes/conexao.php');
    require_once('../../funcoes/funcoesadm.php');

    $idUser = $_SESSION['id_user'] ?? null;

    verificaradm($pdo, $idUser);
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
    <title>Pettisco - Serviços</title>
    <style>
        .conteudo-admin {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
        }

        .secao-admin {
            flex: 1 1 450px;
            min-width: 0;
        }

        @media (max-width: 950px) {
            .conteudo-admin {
                flex-direction: column;
            }

            .secao-admin {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>
    <header class="titulo-admin">
        <h1>Central de Serviços</h1>
    </header>
    <main class="conteudo-admin">
        <section class="secao-admin">
            <?php require_once('crud_servicos.php') ?>
        </section>

        <section class="secao-admin">
            <?php require_once('crud_valor_servicos.php')?>
        </section>
    </main>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>