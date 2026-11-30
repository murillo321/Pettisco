const inputBusca = document.getElementById('busca-header');
const caixaResultados = document.getElementById('busca-resultados');
let tempoBusca;

inputBusca.addEventListener('input', function () {
    clearTimeout(tempoBusca);
    const pesquisa = inputBusca.value.trim();
    if (pesquisa.length < 2) {
        caixaResultados.innerHTML = '';
        caixaResultados.style.display = 'none';
        return;
    }
    tempoBusca = setTimeout(function () {
        fetch('/back-end/paginas/buscar_produto_header.php?pesquisa=' + encodeURIComponent(pesquisa))
            .then(function (resposta) {
                return resposta.json();
            })
            .then(function (produtos) {
                caixaResultados.innerHTML = '';
                caixaResultados.style.display = 'block';
                if (produtos.length === 0) {
                    caixaResultados.innerHTML = '<p class="busca-sem-resultados">Nenhum produto encontrado.</p>';
                    return;
                }
                produtos.forEach(function (produto) {
                    const item = document.createElement('a');
                    item.classList.add('busca-produto');
                    item.href = 'visao-produto.php?produto=' + produto.id_produto;
                    const imagem = document.createElement('img');
                    imagem.src = produto.foto;
                    imagem.alt = produto.nome_produto;
                    const informacoes = document.createElement('section');
                    informacoes.classList.add('busca-produto-info');
                    const nome = document.createElement('p');
                    nome.textContent = produto.nome_produto;
                    const preco = document.createElement('span');
                    preco.textContent = Number(produto.preco).toLocaleString('pt-BR', {
                        style: 'currency',
                        currency: 'BRL'
                    });
                    informacoes.appendChild(nome);
                    informacoes.appendChild(preco);
                    item.appendChild(imagem);
                    item.appendChild(informacoes);
                    caixaResultados.appendChild(item);
                });
            })
            .catch(function (erro) {
                console.error('Erro ao buscar produtos:', erro);
            });
    }, 250);
});
document.addEventListener('click', function (evento) {
    if (!inputBusca.contains(evento.target) && !caixaResultados.contains(evento.target)) {
        caixaResultados.style.display = 'none';
    }
});
inputBusca.addEventListener('focus', function () {
    if (caixaResultados.innerHTML.trim() !== '' && inputBusca.value.trim().length >= 2) {
        caixaResultados.style.display = 'block';
    }
});
console.log('JavaScript da busca carregado!');