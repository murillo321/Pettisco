<?php
session_start();
if (!isset($_SESSION['cadastro_concluido'])) {
    header('Location: login.php');
    exit();
}
require_once('../../funcoes/conexao.php');

$idUser = $_SESSION['id_user'];
    
$possiveisAbas = [
    'visao-geral' => 'Visão Geral',
    'administradores' => 'Administradores',
    'pets' => 'Pets',
    'Produtos' => 'Produtos',
    'usuarios' => 'Usuários',
    'convites' => 'Convites',
    'racas' => 'Raças',
    'servicos-geral' => 'Serviços'
];

$aba = $_GET['aba'] ?? 'visao-geral';




?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/adm.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/paginaadm.css">
    <link rel="shortcut icon" href="../../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <title>ADM - Pettisco</title>
</head>
<body>
    <nav>
        <img src="../../../front-end/img/logos/logo-fundo-claro-deitada.png" alt="">
        <?php
            foreach ($possiveisAbas as $abaAtual => $titulo) {
                $classeAtiva = $aba === $abaAtual ? 'ativo' : '';
                echo '<a href="?aba=' . rawurlencode($abaAtual) . '" class="' . $classeAtiva . '">'
                    . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8')
                    . '</a>';
            }
        ?>
        <a href="../../funcoes/logout.php">Sair</a>
    </nav>

    <main>
        <?php
        
        switch ($aba) {
            case 'visao-geral':
                require_once('visao-geral.php');
                break;
            case 'administradores':
                require_once('mostrar_adm.php');
                break;
            case 'servicos-geral':
                require_once('servicos_geral.php');
                break;
            case 'pets':
                require_once('pets.php');
                break;
            case 'Produtos':
                require_once('produtos.php');
                break;
            case 'usuarios':
                require_once('usuarios.php');
                break;
            case 'convites':
                require_once('convites.php');
                break;
            case 'racas':
                require_once('racas.php');
                break;
            default:
                echo "<p>Aba inválida.</p>";
                break;
        }

        ?>
    </main>

    <script>
        lucide.createIcons();
    </script>    
</body>
</html>