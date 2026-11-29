// Modal de cadastro
        const modal = document.getElementById('modal');
        const abrirModal = document.getElementById('abrirModal');
        const fecharModal = document.getElementById('fecharModal');

        abrirModal.addEventListener('click', () => {
            modal.showModal();
        });

        fecharModal.addEventListener('click', () => {
            modal.close();
        });


        // Seleção de espécie e raça no cadastro
        const especie = document.getElementById('especie_pet');
        const raca = document.getElementById('raca_pet');

        especie.addEventListener('change', () => {
            const idEspecie = especie.value;
            raca.value = '';
            Array.from(raca.options).forEach(opcao => {
                if (opcao.value === '') return;
                opcao.hidden = opcao.dataset.especie !== idEspecie;
            });
            raca.disabled = !idEspecie;
        });

        raca.disabled = true;

        // Modal de edição
        const modalEditar = document.getElementById('modalEditar');

        const botoesEditar = document.querySelectorAll('.abrirEditar');
        const fecharEditar = document.getElementById('fecharEditar');

        const editarImagemPet = document.getElementById('editarImagemPet');
        const editarTituloPet = document.getElementById('editarTituloPet');
        const editarIdPet = document.getElementById('editarIdPet');
        const editarDonoPet = document.getElementById('editarDonoPet');
        const editarNomePet = document.getElementById('editarNomePet');
        const editarEspeciePet = document.getElementById('editarEspeciePet');
        const editarRacaPet = document.getElementById('editarRacaPet');
        const editarPesoPet = document.getElementById('editarPesoPet');


        function filtrarRacas(selectEspecie, selectRaca, idRaca = '') {
            const idEspecie = selectEspecie.value;
            selectRaca.value = '';
            Array.from(selectRaca.options).forEach(opcao => {
                if (opcao.value === '') return;
                opcao.hidden = opcao.dataset.especie !== idEspecie;
            });

            selectRaca.disabled = !idEspecie;

            if (idRaca && idEspecie) {
                selectRaca.value = idRaca;
            }
        }

        botoesEditar.forEach(botao => {
            botao.addEventListener('click', () => {
                editarTituloPet.textContent = botao.dataset.nomepet;
                const fotoPet = botao.dataset.foto;
                if (fotoPet) {
                    editarImagemPet.src = '../../../front-end/' + fotoPet;
                } else {
                    editarImagemPet.src = '../../../front-end/img/perfil/pet/pet-sem-foto.png';
                }

                editarIdPet.value = botao.dataset.idpet;
                editarDonoPet.value = botao.dataset.iduser;
                editarNomePet.value = botao.dataset.nomepet;
                editarEspeciePet.value = botao.dataset.especie;
                editarPesoPet.value = botao.dataset.peso;

                filtrarRacas(
                    editarEspeciePet,
                    editarRacaPet,
                    botao.dataset.raca
                );
                modalEditar.showModal();
            });
        });

        editarEspeciePet.addEventListener('change', () => {
            filtrarRacas(
                editarEspeciePet,
                editarRacaPet
            );
        });

        fecharEditar.addEventListener('click', () => {
            modalEditar.close();
        });

        const inputImagem = document.querySelector('#foto_pet');
        const previewImagem = document.querySelector('#previewFotoPet');
        const nomeArquivo = document.querySelector('#nomeArquivo');

        const imagemPadrao = previewImagem.src;

        inputImagem.addEventListener('change', function() {

            const arquivo = this.files[0];

            if (arquivo) {

                // Verifica se é uma imagem
                if (!arquivo.type.startsWith('image/')) {
                    alert('Selecione um arquivo de imagem válido!');
                    this.value = '';
                    previewImagem.src = imagemPadrao;
                    nomeArquivo.textContent = 'Nenhuma imagem selecionada';
                    return;
                }

                // Exibe o nome do arquivo
                nomeArquivo.textContent = arquivo.name;

                // Cria a pré-visualização
                const leitor = new FileReader();

                leitor.onload = function(e) {
                    previewImagem.src = e.target.result;
                };

                leitor.readAsDataURL(arquivo);

            } else {
                previewImagem.src = imagemPadrao;
                nomeArquivo.textContent = 'Nenhuma imagem selecionada';
            }

        });

        const inputEditarFotoPet = document.getElementById('editarFotoPet');
        const previewEditarFotoPet = document.getElementById('editarImagemPet');

        if (inputEditarFotoPet && previewEditarFotoPet) {
            inputEditarFotoPet.addEventListener('change', function() {
                const arquivo = this.files[0];

                if (!arquivo) return;

                if (!['image/jpeg', 'image/png', 'image/webp'].includes(arquivo.type)) {
                    alert('Selecione uma imagem válida!');
                    this.value = '';
                    return;
                }

                previewEditarFotoPet.src = URL.createObjectURL(arquivo);
            });
        }