const mensagemCarrinho = document.getElementById('mensagem-carrinho');
const contadorCarrinho = document.querySelector('.site-header-contador');
const formularioSelecao = document.getElementById('form-selecao-produtos');
const caixasProdutos = document.querySelectorAll('.carrinho-checkbox');
const selecionarTodos = document.getElementById('selecionar-todos');
const resumoProdutos = document.querySelectorAll('#resumo-produtos span');
const totalProdutos = document.getElementById('total-produtos');
const freteValor = document.getElementById('frete-valor');
const botaoFinalizar = document.querySelector('.botao-continuar-compra');
const botaoRemover = document.querySelector('.carrinho-remover-selecionados');
const controles = document.querySelectorAll('.carrinho-pagina input, .carrinho-pagina button');
let atualizando = false;

function atualizarSelecao() {
    const selecionados = document.querySelectorAll('.carrinho-checkbox:checked').length;
    selecionarTodos.checked = selecionados === caixasProdutos.length;
    selecionarTodos.indeterminate = selecionados > 0 && selecionados < caixasProdutos.length;
    botaoRemover.disabled = selecionados === 0;
    botaoFinalizar.disabled = selecionados === 0;
}

async function atualizarCarrinho(formularioQuantidade) {
    if (atualizando) {
        return;
    }

    const quantidade = formularioQuantidade?.querySelector('[name="quantidade"]');
    if (quantidade && !quantidade.reportValidity()) {
        quantidade.value = quantidade.defaultValue;
        return;
    }

    const dados = new FormData(formularioSelecao);
    if (formularioQuantidade) {
        new FormData(formularioQuantidade).forEach((valor, nome) => dados.set(nome, valor));
    }

    atualizando = true;
    controles.forEach(controle => controle.disabled = true);

    try {
        const resposta = await fetch(window.location.href, { method: 'POST', body: dados });
        const resultado = await resposta.json();
        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || 'Não foi possível atualizar o carrinho.');
        }

        if (quantidade) {
            quantidade.value = resultado.quantidade;
            quantidade.defaultValue = resultado.quantidade;
            formularioQuantidade.closest('.carrinho-item').querySelector('.carrinho-subtotal').textContent = `R$ ${resultado.subtotal}`;
        }
        caixasProdutos.forEach(caixa => caixa.defaultChecked = caixa.checked);
        contadorCarrinho.textContent = resultado.contador;
        resumoProdutos[0].textContent = `Produtos (${resultado.resumo.quantidade})`;
        resumoProdutos[1].textContent = `R$ ${resultado.resumo.valor_formatado}`;
        freteValor.textContent = `R$ ${resultado.resumo.frete_formatado}`;
        totalProdutos.textContent = `R$ ${resultado.resumo.total_formatado}`;
        mensagemCarrinho.hidden = true;
    } catch (erro) {
        if (quantidade) {
            quantidade.value = quantidade.defaultValue;
        }
        caixasProdutos.forEach(caixa => caixa.checked = caixa.defaultChecked);
        mensagemCarrinho.textContent = erro.message;
        mensagemCarrinho.hidden = false;
    } finally {
        atualizando = false;
        controles.forEach(controle => controle.disabled = false);
        atualizarSelecao();
    }
}

document.querySelectorAll('.carrinho-form-quantidade').forEach((formulario) => {
    const quantidade = formulario.querySelector('[name="quantidade"]');

    quantidade.addEventListener('change', () => atualizarCarrinho(formulario));
    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        atualizarCarrinho(formulario);
    });
    formulario.querySelectorAll('[data-quantidade]').forEach((botao) => {
        botao.addEventListener('click', () => {
            if (botao.dataset.quantidade === 'aumentar') {
                quantidade.stepUp();
            } else {
                quantidade.stepDown();
            }
            atualizarCarrinho(formulario);
        });
    });
});

caixasProdutos.forEach((caixa) => {
    caixa.addEventListener('change', () => atualizarCarrinho());
});

if (formularioSelecao) {
    selecionarTodos.addEventListener('change', () => {
        caixasProdutos.forEach(caixa => caixa.checked = selecionarTodos.checked);
        atualizarCarrinho();
    });
    formularioSelecao.addEventListener('submit', (evento) => {
        if (atualizando) {
            evento.preventDefault();
        }
    });
}
