<?php
    require_once('../../funcoes/conexao.php');
    require('../../funcoes/funcoesadm.php');
    session_start();

    $id_user = $_SESSION['id_user'];
    verificaradm($pdo, $id_user);

    $sql = $pdo->query("select id_agendamento, data, horario,status, pet.nome AS nome_pet, user.username, servico.nome_servico from agendamentos LEFT JOIN pet ON agendamentos.id_pet = pet.id_pet LEFT JOIN user ON agendamentos.id_user = user.id_user LEFT JOIN servico ON agendamentos.id_servico = servico.id_servico ORDER BY data DESC, horario ASC;");
    $consultas = $sql->fetchAll(PDO::FETCH_ASSOC);

    function status_consulta($status) {
    if ($status == 1){
        return ['Agendada', 'agendada'];
    } 
    elseif ($status == 2){
        return ['Concluída', 'concluida'];
    }
    else{
        return ['Cancelada', 'cancelada'];
        }
    }
    if(isset($_GET['excluir'])){
        $sql = $pdo->prepare('update agendamentos set status = 0 where id_agendamento = :id;');
        $sql->execute([
            ':id' => $_GET['excluir']
        ]);
        header('location: mostrar_consultas.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Consultas</title>
    <link rel="stylesheet" href="../../../front-end/css/main.css">
    <link rel="stylesheet" href="../../../front-end/css/pages/mostrar_consultas.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
</head>
<body>
    <main class="pagina-consultas">
            <h1>Consultas</h1>
        <section class="painel-consultas">
            <div class="tabela-scroll">
                <table class="tabela-consultas">
                    <thead>
                        <tr>
                            <th>Pet</th>
                            <th>Dono</th>
                            <th>Serviço</th>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Status</th>
                            <th>Excluir</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($consultas)){ ?>
                        <tr>
                            <td colspan="8" class="sem-consultas">Nenhuma consulta cadastrada.</td>
                        </tr>
                    <?php }else{ ?>
                        <?php foreach ($consultas as $consulta){
                            [$statusTexto, $statusClasse] = status_consulta($consulta['status']);
                        ?>
                        <tr>
                            <td><?php echo $consulta['nome_pet']; ?></td>
                            <td><?php echo $consulta['username']; ?></td>
                            <td><?php echo $consulta['nome_servico']; ?></td>
                            <td><?php echo $consulta['data']; ?></td>
                            <td><?php echo $consulta['horario']; ?></td>
                            <td><span class="status <?php echo $statusClasse ?>"><?php echo $statusTexto; ?></span></td>
                            <td>
                                <?php if ($consulta['status'] == 1) { ?>
                                    <a class="botao-excluir"  href="?excluir=<?php echo $consulta['id_agendamento']; ?>" onclick="return confirm('Deseja realmente excluir este agendamento?')">
                                        Excluir
                                    </a>
                                <?php }else{ ?>
                                    <span class="botao-desabilitado">
                                        Excluir
                                    </span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
