const nomeCategoria = document.getElementById('nome_categoria');
const identificador = document.getElementById('identificador');

nomeCategoria.addEventListener('input', () => {
    let texto = nomeCategoria.value;

    texto = texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    texto = texto.toLowerCase();

    texto = texto.replace(/[^a-z0-9\s-]/g, '');

    texto = texto.trim().replace(/\s+/g, '-');

    identificador.value = texto;
});