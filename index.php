<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conheça o Pettisco: produtos para a rotina do seu pet e agendamentos em um só lugar.">
    <meta name="theme-color" content="#0B3C49">
    <title>Pettisco — Bom pra ele. Bom pra você.</title>
    <link rel="icon" href="front-end/img/logos/favicon.ico">
    <link rel="stylesheet" href="front-end/css/base/variables.css">
    <link rel="stylesheet" href="front-end/css/base/global.css">
    <link rel="stylesheet" href="front-end/css/pages/index.css">
</head>
<body class="inicio">
    <header class="inicio-header inicio-container">
        <a class="inicio-logo" href="index.php" aria-label="Pettisco, página inicial">
            <img src="front-end/img/logos/logo-fundo-claro-deitada.png" alt="Pettisco" width="180" height="70">
        </a>
        <nav class="inicio-nav" aria-label="Navegação principal">
            <a href="#produtos">Produtos</a>
            <a href="#cuidados">Cuidados</a>
            <a href="#sobre">Sobre o Pettisco</a>
        </nav>
        <a class="inicio-entrar" href="back-end/paginas/login.php">Entrar na minha conta</a>
    </header>

    <main id="conteudo">
        <section class="inicio-hero inicio-container" aria-labelledby="titulo-inicio">
            <section class="inicio-hero-texto">
                <p class="inicio-apresentacao">Pra quem é da família.</p>
                <h1 id="titulo-inicio">A vida fica melhor com eles.</h1>
                <p>Da primeira brincadeira ao cuidado de todo dia. Encontre o que seu pet precisa para aproveitar a vida ao seu lado.</p>
                <section class="inicio-acoes">
                    <a class="inicio-botao" href="back-end/paginas/produtos.php">Explorar produtos</a>
                    <a class="inicio-link" href="back-end/paginas/agendamento.php">Agendar um cuidado</a>
                </section>
                <p class="inicio-nota">Pequenos cuidados. Muitos rabinhos felizes.</p>
            </section>
            <figure class="inicio-hero-foto">
                <img src="front-end/img/inicio/pets-pettisco.png" alt="Um golden retriever com uma bolinha laranja e um gato lado a lado" width="1536" height="1024" fetchpriority="high">
                <figcaption>O melhor da rotina é ter companhia.</figcaption>
            </figure>
        </section>

        <section class="inicio-produtos inicio-container" id="produtos" aria-labelledby="titulo-produtos">
            <section class="inicio-titulo-secao">
                <section><p>Escolhas para o dia a dia</p><h2 id="titulo-produtos">Tem carinho em cada detalhe.</h2></section>
                <a class="inicio-link" href="back-end/paginas/produtos.php">Conhecer a loja</a>
            </section>
            <section class="inicio-vitrine">
                <a class="inicio-produto" href="back-end/paginas/produtos.php">
                    <section class="inicio-produto-foto inicio-fundo-pessego"><img src="front-end/img/produtos/Bola%20de%20Borracha%20Resistente.webp" alt="Bola de borracha para brincar" loading="lazy" width="360" height="320"></section>
                    <p>Hora de brincar</p><h3>Bola de borracha resistente</h3>
                </a>
                <a class="inicio-produto" href="back-end/paginas/produtos.php">
                    <section class="inicio-produto-foto inicio-fundo-verde"><img src="front-end/img/produtos/Coleira%20Ajust%C3%A1vel%20Azul.webp" alt="Coleira ajustável azul" loading="lazy" width="360" height="320"></section>
                    <p>Partiu passeio</p><h3>Coleira ajustável azul</h3>
                </a>
                <a class="inicio-produto" href="back-end/paginas/produtos.php">
                    <section class="inicio-produto-foto inicio-fundo-lilas"><img src="front-end/img/produtos/Mordedor%20de%20Corda%20Colorido.webp" alt="Mordedor de corda colorido" loading="lazy" width="360" height="320"></section>
                    <p>sectionersão de sobra</p><h3>Mordedor de corda colorido</h3>
                </a>
                <a class="inicio-produto" href="back-end/paginas/produtos.php">
                    <section class="inicio-produto-foto inicio-fundo-amarelo"><img src="front-end/img/produtos/Shampoo%20Neutro%20para%20C%C3%A3es%20500ml.webp" alt="Shampoo neutro para cães, 500 ml" loading="lazy" width="360" height="320"></section>
                    <p>Cuidado que faz bem</p><h3>Shampoo neutro para cães</h3>
                </a>
            </section>
        </section>

        <section class="inicio-cuidado" id="cuidados" aria-labelledby="titulo-cuidado">
            <section class="inicio-container inicio-cuidado-grid">
                <section class="inicio-cuidado-titulo"><p>Um tempo só para ele</p><h2 id="titulo-cuidado">Cuidar também é um jeito de dizer “eu te amo”.</h2></section>
                <section class="inicio-cuidado-texto"><p>Reserve um momento para o bem-estar do seu pet. Consulte os horários na nossa página de agendamentos e organize o próximo cuidado.</p><a class="inicio-botao inicio-botao-claro" href="back-end/paginas/agendamento.php">Ver agendamentos</a></section>
            </section>
        </section>

        <section class="inicio-sobre inicio-container" id="sobre" aria-labelledby="titulo-sobre">
            <section><p>Prazer, Pettisco.</p><h2 id="titulo-sobre">Seu pet tem um lugar na sua família. E por aqui também.</h2></section>
            <section class="inicio-sobre-texto"><p>A gente sabe: não é só uma bolinha, um passeio ou um banho. São os pequenos momentos que fazem parte de uma vida juntos.</p><p>O Pettisco reúne produtos e agendamentos para ajudar você a cuidar de quem deixa seus dias mais felizes.</p><a class="inicio-link" href="back-end/paginas/cadastro.php">Criar minha conta</a></section>
        </section>

        <section class="inicio-convite inicio-container" aria-labelledby="titulo-convite">
            <h2 id="titulo-convite">Vamos deixar essa rotina mais feliz?</h2>
            <a class="inicio-botao" href="back-end/paginas/cadastro.php">Fazer parte do Pettisco</a>
        </section>
    </main>
    <footer class="inicio-footer inicio-container">
        <a href="index.php" class="inicio-logo"><img src="front-end/img/logos/logo-fundo-claro-deitada.png" alt="Pettisco, início" width="150" height="60" loading="lazy"></a>
        <p>Bom pra ele. Bom pra você.</p>
        <nav aria-label="Links do rodapé"><a href="back-end/paginas/produtos.php">Produtos</a><a href="back-end/paginas/agendamento.php">Agendamentos</a><a href="back-end/paginas/login.php">Minha conta</a></nav>
    </footer>
</body>
</html>
