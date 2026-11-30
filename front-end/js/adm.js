// Máscara de CPF
const campoCpf = document.getElementById('cpf');

if (campoCpf) {
    campoCpf.addEventListener('input', (evento) => {
        let valor = evento.target.value.replace(/\D/g, '').slice(0, 11);

        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

        evento.target.value = valor;
    });
}


// Modais
const modal1 = document.getElementById('modal1');
const modal2 = document.getElementById('modal2');

function abrir_modal() {
    if (modal1) {
        modal1.showModal();
    }
}

function fechar_modal() {
    if (modal1) {
        modal1.close();
    }
}

function abrir_modal2() {
    if (modal2) {
        modal2.showModal();
    }
}

function fechar_modal2() {
    if (modal2) {
        modal2.close();
    }

    window.location.href = 'adm.php?aba=administradores';
}


// Abrir modal automaticamente se existir token
if (modal2 && modal2.dataset.abrir === 'true') {
    abrir_modal2();
}


// Fechar modal clicando fora dele
[modal1, modal2].forEach((modal) => {
    if (!modal) return;

    modal.addEventListener('click', (evento) => {
        if (evento.target === modal) {
            modal.close();
        }
    });
});


const ordem = document.getElementById('ordem');
const listaAdm = document.getElementById('corpo-tabela-adm');

if (ordem && listaAdm) {
    ordem.addEventListener('change', async () => {
        try {
            const resposta = await fetch(
                'filtrar_adm.php?ordem=' + encodeURIComponent(ordem.value)
            );

            if (!resposta.ok) {
                throw new Error('Falha ao carregar a lista.');
            }

            const adms = await resposta.json();

            listaAdm.innerHTML = '';

            if (adms.length === 0) {
                const linha = document.createElement('tr');
                const td = document.createElement('td');

                td.colSpan = 5;
                td.className = 'sem-adm';
                td.textContent = 'Nenhum administrador cadastrado.';

                linha.appendChild(td);
                listaAdm.appendChild(linha);
                return;
            }

            adms.forEach(adm => {
                const linha = document.createElement('tr');
                linha.className = 'linha-adm';

                const tdFoto = document.createElement('td');

                const foto = document.createElement('img');
                foto.src = '../../../front-end/img/' + (adm.foto_url || '');
                foto.alt = 'Foto de ' + adm.username;
                foto.className = 'foto-perfil';

                tdFoto.appendChild(foto);

                const tdNome = document.createElement('td');
                tdNome.className = 'nome';
                tdNome.textContent = adm.username;

                const tdCpf = document.createElement('td');
                tdCpf.textContent = adm.cpf;

                const tdEmail = document.createElement('td');
                tdEmail.textContent = adm.email;

                const tdExcluir = document.createElement('td');

                const excluir = document.createElement('a');
                excluir.href = 'adm.php?aba=administradores&id=' + encodeURIComponent(adm.id_user);
                excluir.className = 'excluir-adm';
                excluir.textContent = 'Excluir adm';

                excluir.addEventListener('click', (evento) => {
                    if (!confirm(
                        'Deseja mesmo remover de administrador o usuário: '
                        + adm.username + '?'
                    )) {
                        evento.preventDefault();
                    }
                });

                tdExcluir.appendChild(excluir);

                linha.append(tdFoto, tdNome, tdCpf, tdEmail, tdExcluir);

                listaAdm.appendChild(linha);
            });

        } catch (erro) {
            alert('Não foi possível filtrar os administradores.');
            console.error(erro);
        }
    });
}
