<?php
require_once __DIR__ . '/../funcoes/conexao.php';
session_start();

// $id_user = $_SESSION['id_user'];
$id_user = 3;

$horarios_validos = ['08:00', '10:00', '12:00', '14:00', '16:00'];
$data = $_GET['data'] ?? $_POST['data'] ?? '';
$horario = $_GET['horario'] ?? $_POST['horario'] ?? '';
$erro = '';
$sucesso = false;
$data_obj = DateTime::createFromFormat('Y-m-d', $data);

// Busca somente os pets pertencentes ao usuário logado.
$stmt = $pdo->prepare("SELECT pet.id_pet, pet.nome, raca.nome_raca
    FROM pet
    LEFT JOIN raca ON pet.id_raca = raca.id_raca
    WHERE pet.id_user = ?
    ORDER BY pet.nome ASC");
$stmt->execute([$id_user]);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Busca os serviços cadastrados.
$servicos = $pdo->query("SELECT id_servico, nome_servico, descricao FROM servico ORDER BY nome_servico ASC")
    ->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['id_pet'])) {
    $id_pet = $_POST['id_pet'];
    $id_servico = $_POST['id_servico'];

    $stmt = $pdo->prepare("SELECT id_pet FROM pet WHERE id_pet = ? AND id_user = ?");
    $stmt->execute([$id_pet, $id_user]);
    $pet_valido = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT id_servico FROM servico WHERE id_servico = ?");
    $stmt->execute([$id_servico]);
    $servico_valido = $stmt->fetchColumn();

    if (!$pet_valido || !$servico_valido) {
        $erro = 'Selecione um pet e um serviço válidos.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO agendamentos (id_user, id_servico, data, horario, status, id_pet)
                VALUES (?, ?, ?, ?, 1, ?)");

            $stmt->execute([$id_user, $id_servico, $data, $horario, $id_pet]);
            $sucesso = true;

        } catch (PDOException $e) {
            $erro = 'Não foi possível realizar o agendamento.';
        }
    }
}
$data_exibicao = $data_obj ? $data_obj->format('d/m/Y') : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Confirmar agendamento</title>
    <link rel="stylesheet" href="../../front-end/css/main.css">
    <link rel="stylesheet" href="../../front-end/css/pages/agendar_servico.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon"> 
</head>
<body>
    <?php require_once __DIR__ . '/../componentes/header.php'; ?>
    <main class="container-agendar">
        <h1>Agendar serviço</h1>
        <p class="subtitulo-agendar">Confira a data e o horário e escolha seu pet e o serviço.</p>
        <section class="painel-agendar">
            <?php if ($sucesso): ?>
                <section class="mensagem-sucesso">
                    <h2>Agendamento realizado!</h2>
                    <p>Seu agendamento foi registrado com sucesso.</p>
                    <p><strong>Data:</strong> <?= htmlspecialchars($data_exibicao) ?></p>
                    <p><strong>Horário:</strong> <?= htmlspecialchars($horario) ?></p>
                    <a class="botao-agendar" href="agendamento.php">Voltar ao calendário</a>
                </section>
            <?php else: ?>
                <?php if ($erro): ?>
                    <p class="mensagem-erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <?php if ($data_obj && $erro === '' || ($data_obj && $data_obj >= new DateTime('today') && in_array($horario, $horarios_validos, true) && (int)$data_obj->format('w') !== 0 && (int)$data_obj->format('w') !== 6)): ?>
                    <section class="resumo-horario">
                        <section><span>Data selecionada</span><strong><?= htmlspecialchars($data_exibicao) ?></strong></section>
                        <section><span>Horário selecionado</span><strong><?= htmlspecialchars($horario) ?></strong></section>
                    </section>
                    <?php if (count($pets) > 0): ?>
                        <form method="POST" class="form-agendar">
                            <input type="hidden" name="data" value="<?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="horario" value="<?= htmlspecialchars($horario, ENT_QUOTES, 'UTF-8') ?>">
                            <section class="campo-agendar">
                                <label for="id_pet">Qual pet será atendido?</label>
                                <select name="id_pet" id="id_pet" required>
                                    <option value="">Selecione seu pet</option>
                                    <?php foreach ($pets as $pet): ?>
                                        <option value="<?= $pet['id_pet'] ?>">
                                            <?= htmlspecialchars($pet['nome'], ENT_QUOTES, 'UTF-8') ?><?= $pet['nome_raca'] ? ' — ' . htmlspecialchars($pet['nome_raca'], ENT_QUOTES, 'UTF-8') : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </section>
                            <section class="campo-agendar">
                                <label for="id_servico">Qual serviço deseja?</label>
                                <select name="id_servico" id="id_servico" required>
                                    <option value="">Selecione um serviço</option>
                                    <?php foreach ($servicos as $servico): ?>
                                        <option value="<?= $servico['id_servico'] ?>">
                                            <?= htmlspecialchars($servico['nome_servico'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </section>

                            <button type="submit" class="botao-agendar">Confirmar agendamento</button>
                        </form>
                    <?php else: ?>
                        <p>Você ainda não cadastrou nenhum pet. Cadastre um pet antes de agendar.</p>
                        <a class="botao-agendar" href="cadastrar_pet.php">Cadastrar pet</a>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>


    <?php require_once __DIR__ . '/../componentes/footer.php'; ?>
</body>
</html>
