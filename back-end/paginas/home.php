<?php
    require_once __DIR__ . '/../funcoes/conexao.php';
    session_start();
    if (!isset($_SESSION['cadastro_concluido'])) {
        header("location:cadastro.php");
        exit();
    }
    $id_user = $_SESSION['id_user'];
    $hoje = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT agendamentos.data, agendamentos.horario, agendamentos.status, pet.nome AS nome_pet, servico.nome_servico FROM agendamentos LEFT JOIN pet ON agendamentos.id_pet = pet.id_pet LEFT JOIN servico ON agendamentos.id_servico = servico.id_servico WHERE agendamentos.id_user = ? AND agendamentos.data >= ? AND agendamentos.status = 1 ORDER BY agendamentos.data ASC, agendamentos.horario ASC");
    $stmt->execute([$id_user, $hoje]);
    $consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt = $pdo->prepare("SELECT pet.id_pet, pet.nome, raca.nome_raca FROM pet LEFT JOIN raca ON pet.id_raca = raca.id_raca WHERE pet.id_user = ? ORDER BY pet.nome ASC");
    $stmt->execute([$id_user]);
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pettisco - Home</title>
    <link rel="stylesheet" href="../../front-end/css/main.css">
    <link rel="stylesheet" href="../../front-end/css/pages/home.css">
    <link rel="shortcut icon" href="../../front-end/img/logos/favicon.ico" type="image/x-icon">
</head>
<body>
<?php require_once __DIR__ . '/../componentes/header.php'; ?>
<main class="home-container">
    <section class="home-boas-vindas">
        <h1>Olá, seja bem-vindo(a) ao Pettisco!</h1>
    </section>
    <section class="home-consultas">
        <section class="home-titulo">
            <h2>Consultas agendadas</h2>
            <a href="agendamento.php">Ver todas</a>
        </section>
        <?php if (count($consultas) > 0): ?>
            <section class="lista-consultas">
                <?php foreach ($consultas as $consulta): ?>
                    <article class="card-consulta">
                        <section class="consulta-data">
                            <span><?= date('d', strtotime($consulta['data'])) ?></span>
                            <span><?= date('m/Y', strtotime($consulta['data'])) ?></span>
                        </section>
                        <section class="consulta-info">
                            <h3><?= htmlspecialchars($consulta['nome_pet']) ?></h3>
                            <p><?= htmlspecialchars($consulta['nome_servico']) ?></p>
                            <span><?= htmlspecialchars(substr($consulta['horario'], 0, 5)) ?></span>
                        </section>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php else: ?>
            <section class="consultas-vazias">
                <p>Você ainda não possui consultas agendadas.</p>
                <a href="agendamento.php">Agendar consulta</a>
            </section>
        <?php endif; ?>
    </section>
    <section class="home-atalhos">
        <h2>Atalhos</h2>
        <section class="atalhos-grid">
            <a href="perfil.php" class="card-atalho">
                <section class="atalho-icone">＋</section>
                <section>
                    <h3>Cadastrar pet</h3>
                    <p>Adicione um novo membro da família.</p>
                </section>
            </a>
            <a href="agendamento.php" class="card-atalho">
                <section class="atalho-icone">📅</section>
                <section>
                    <h3>Agendar consulta</h3>
                    <p>Marque um serviço para seu pet.</p>
                </section>
            </a>
        </section>
    </section>
    <section class="home-pets">
        <section class="home-titulo">
            <h2>Pets cadastrados</h2>
            <span><?= count($pets) ?> pets</span>
        </section>
        <section class="home-busca">
            <input type="search" id="buscar_pet" placeholder="Buscar pet pelo nome...">
        </section>
        <section class="pets-grid" id="lista-pets">
            <?php foreach ($pets as $pet): ?>
                <article class="card-pet" data-nome="<?= htmlspecialchars(mb_strtolower($pet['nome']), ENT_QUOTES, 'UTF-8') ?>">
                    <section class="pet-icone">🐾</section>
                    <section class="pet-info">
                        <h3><?= htmlspecialchars($pet['nome']) ?></h3>
                        <p><?= htmlspecialchars($pet['nome_raca'] ?? 'Raça não informada') ?></p>
                    </section>
                    <a href="perfil.php" class="pet-ver-mais">Ver perfil</a>
                </article>
            <?php endforeach; ?>
            <p class="pets-vazios" id="pets_nao_encontrados" style="display:none;">Nenhum pet encontrado.</p>
            <?php if (count($pets) === 0): ?>
                <section class="nenhum-pet">
                    <p>Você ainda não cadastrou nenhum pet.</p>
                    <a href="perfil.php">Cadastrar meu primeiro pet</a>
                </section>
            <?php endif; ?>
        </section>
    </section>
</main>
<?php require_once __DIR__ . '/../componentes/footer.php'; ?>
<script>
document.getElementById('buscar_pet').addEventListener('input', function () {
    const busca = this.value.trim().toLocaleLowerCase('pt-BR');
    const cards = document.querySelectorAll('.card-pet');
    let encontrados = 0;
    cards.forEach(function (card) {
        const visivel = card.dataset.nome.includes(busca);
        card.hidden = !visivel;
        card.style.display = visivel ? '' : 'none';
        if (visivel) encontrados++;
    });
    document.getElementById('pets_nao_encontrados').style.display =
        cards.length > 0 && encontrados === 0 ? '' : 'none';
});
</script>
</body>
</html>
