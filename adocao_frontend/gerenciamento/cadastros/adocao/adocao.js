const API_URL = "http://localhost/projeto/adocao_api";

document.addEventListener('DOMContentLoaded', function () {
    carregarAdocoes();
    carregarAnimaisEAdotantes();

    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    const closeButtons = document.querySelectorAll('.close-modal-btn, .close-modal-action');

    function closeModal(modalElement) {
        modalElement.classList.remove('active');
    }

    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            closeModal(editModal);
            closeModal(deleteModal);
        });
    });

    [editModal, deleteModal].forEach(m => {
        m.addEventListener('click', (e) => {
            if (e.target === m) closeModal(m);
        });
    });

    document.body.addEventListener('click', function (event) {
        const botaoEditar = event.target.closest('.edit');
        if (botaoEditar) {
            const itemAdocao = botaoEditar.closest('.adotante-item');
            const id = itemAdocao.getAttribute('data-id');
            carregarDadosAdocao(id);
            editModal.classList.add('active');
        }
    });

    document.getElementById('editForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const dados = {
            id: parseInt(document.getElementById('adocaoId').value),
            animal_id: parseInt(document.getElementById('animal').value),
            usuario_id: parseInt(document.getElementById('adotante').value),
            data_adocao: document.getElementById('dataAdocao').value
        };

        try {
            const resposta = await fetch(`${API_URL}/adocoes.php`, {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(dados)
            });

            const resultado = await resposta.json();
            alert(resultado.message);
            closeModal(editModal);
            carregarAdocoes();

        } catch (error) {
            console.error("Erro:", error);
            alert("Erro ao atualizar adoção.");
        }
    });

    document.body.addEventListener('click', function (event) {
        const botaoDeletar = event.target.closest('.delete');
        if (botaoDeletar) {
            const itemAdocao = botaoDeletar.closest('.adotante-item');
            const id = itemAdocao.getAttribute('data-id');

            document.getElementById('itemToDeleteId').value = id;
            deleteModal.classList.add('active');
        }
    });

    document.querySelector('.btn-delete-confirm').addEventListener('click', async function () {
        const id = parseInt(document.getElementById('itemToDeleteId').value);

        try {
            const resposta = await fetch(`${API_URL}/adocoes.php`, {
                method: "DELETE",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: id })
            });

            const resultado = await resposta.json();
            alert(resultado.message);
            closeModal(deleteModal);
            carregarAdocoes();

        } catch (error) {
            console.error("Erro:", error);
            alert("Erro ao excluir adoção.");
        }
    });
});

async function carregarAdocoes() {
    try {
        const resposta = await fetch(`${API_URL}/adocoes.php`);
        const adocoes = await resposta.json();

        const lista = document.querySelector('.adotante-list');
        const badge = document.querySelector('.badge');

        if (!adocoes || adocoes.length === 0) {
            lista.innerHTML = '<p style="text-align: center; color: #6c757d; padding: 40px 0;">Nenhuma adoção registrada.</p>';
            badge.textContent = '0 Adoções';
            return;
        }

        badge.textContent = `${adocoes.length} Adoç${adocoes.length > 1 ? 'ões' : 'ão'}`;

        const [animais, usuarios] = await Promise.all([
            fetch(`${API_URL}/animais.php`).then(r => r.json()),
            fetch(`${API_URL}/usuarios.php`).then(r => r.json())
        ]);

        lista.innerHTML = adocoes.map(adocao => {
            const animal = animais.find(a => a.id == adocao.animal_id);
            const usuario = usuarios.find(u => u.id == adocao.usuario_id);

            return `
                <article class="adotante-item" 
                    data-id="${adocao.id}"
                    data-animal-id="${adocao.animal_id}"
                    data-usuario-id="${adocao.usuario_id}"
                    data-data="${adocao.data_adocao || ''}">
                    <div class="adotante-info">
                        <h3>${usuario ? usuario.nome : 'Adotante não encontrado'}</h3>
                        <p class="info-item">
                            <strong>Animal:</strong> ${animal ? animal.nome : 'Animal não encontrado'}
                        </p>
                        <p class="info-item">
                            <strong>Data:</strong> ${adocao.data_adocao ? new Date(adocao.data_adocao + 'T00:00:00').toLocaleDateString('pt-BR') : 'Não informada'}
                        </p>
                    </div>
                    <div class="adotante-actions">
                        <button class="icon-button edit" aria-label="Editar">
                            <span class="material-icons">edit</span>
                        </button>
                        <button class="icon-button delete" aria-label="Excluir">
                            <span class="material-icons">delete</span>
                        </button>
                    </div>
                </article>
            `;
        }).join('');

    } catch (error) {
        console.error("Erro:", error);
        alert("Erro ao carregar adoções.");
    }
}

async function carregarAnimaisEAdotantes() {
    try {
        const [animais, usuarios] = await Promise.all([
            fetch(`${API_URL}/animais.php`).then(r => r.json()),
            fetch(`${API_URL}/usuarios.php`).then(r => r.json())
        ]);

        const selectAnimal = document.getElementById('animal');
        const selectAdotante = document.getElementById('adotante');

        selectAnimal.innerHTML = '<option value="" disabled selected>Selecione o animal</option>' +
            animais.map(a => `<option value="${a.id}">${a.nome} (${a.especie})</option>`).join('');

        selectAdotante.innerHTML = '<option value="" disabled selected>Selecione o adotante</option>' +
            usuarios.map(u => `<option value="${u.id}">${u.nome}</option>`).join('');

    } catch (error) {
        console.error("Erro:", error);
    }
}

async function carregarDadosAdocao(id) {
    try {
        const resposta = await fetch(`${API_URL}/adocoes.php?id=${id}`);
        const adocao = await resposta.json();

        let idInput = document.getElementById('adocaoId');
        if (!idInput) {
            idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.id = 'adocaoId';
            document.getElementById('editForm').prepend(idInput);
        }

        idInput.value = adocao.id;
        document.getElementById('animal').value = adocao.animal_id;
        document.getElementById('adotante').value = adocao.usuario_id;
        document.getElementById('dataAdocao').value = adocao.data_adocao || '';

    } catch (error) {
        console.error("Erro:", error);
        alert("Erro ao carregar dados da adoção.");
    }
}