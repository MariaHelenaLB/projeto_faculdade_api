const API_URL = "http://localhost/projeto/adocao_api";

function fazerLogout() {
    localStorage.removeItem('ong_logada');
    window.location.href = '../apresentacao/apresentacao.html';
}

function verificarLogin() {
    const ongLogada = localStorage.getItem('ong_logada');
    
    if (!ongLogada) {
        alert('Você precisa fazer login primeiro!');
        window.location.href = '../autenticacao/login/login.html';
        return null;
    }
    
    return JSON.parse(ongLogada);
}

function exibirNomeONG() {
    const ong = verificarLogin();
    
    if (ong) {
        const logoId = document.querySelector('.logo-id');
        if (logoId) {
            logoId.textContent = ong.nome;
        }
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

async function carregarAnimais() {
    try {
        const resposta = await fetch(`${API_URL}/animais.php`);
        const animais = await resposta.json();

        const panelContent = document.querySelector(".panel-content");
        const totalCount = document.querySelector(".total-count");

        if (!animais || animais.length === 0) {
            panelContent.innerHTML = `
                <i class="fa-solid fa-paw empty-icon-main"></i>
                <p class="empty-message">Nenhum animal cadastrado ainda</p>
                <button class="add-first-animal-button" onclick="window.location.href='cadastros/animais/animais.html'">
                    Adicionar Seu Primeiro Animal
                </button>
            `;
            totalCount.textContent = "0 Total";
            return;
        }

        totalCount.textContent = `${animais.length} Total`;

        panelContent.innerHTML = animais.map(animal => {
            const nomeSeguro = escapeHtml(animal.nome);
            
            const fotoHTML = animal.foto 
                ? `<img src="${animal.foto}" alt="${nomeSeguro}" style="
                    width: 80px;
                    height: 80px;
                    object-fit: cover;
                    border-radius: 8px;
                    margin-right: 20px;
                  ">`
                : `<div style="
                    width: 80px;
                    height: 80px;
                    background-color: #e5e7eb;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 20px;
                    color: #6b7280;
                    font-size: 2em;
                  ">🐾</div>`;
            
            return `
                <div class="animal-card" style="
                    border: 1px solid #e5e7eb;
                    border-radius: 8px;
                    padding: 20px;
                    margin-bottom: 15px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    background-color: white;
                ">
                    <div style="display: flex; align-items: center; flex: 1;">
                        ${fotoHTML}
                        <div>
                            <h3 style="margin: 0 0 10px 0; font-size: 1.1em; color: #1f2937;">${nomeSeguro}</h3>
                            <p style="margin: 5px 0; color: #6b7280; font-size: 0.9em;">
                                <strong>Espécie:</strong> ${escapeHtml(animal.especie)} | 
                                <strong>Raça:</strong> ${escapeHtml(animal.raca || 'N/A')} | 
                                <strong>Idade:</strong> ${escapeHtml(animal.idade)}
                            </p>
                            <p style="margin: 5px 0; color: #6b7280; font-size: 0.9em;">
                                <strong>Porte:</strong> ${escapeHtml(animal.porte || 'N/A')} | 
                                <strong>Sexo:</strong> ${escapeHtml(animal.sexo || 'N/A')}
                            </p>
                            <p style="margin: 5px 0; color: #6b7280; font-size: 0.9em;">
                                <strong>Status:</strong> ${escapeHtml(animal.status || 'Disponível')}
                            </p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button onclick='editarAnimal(${animal.id})' style="
                            background-color: #2563eb;
                            color: white;
                            border: none;
                            padding: 8px 16px;
                            border-radius: 4px;
                            cursor: pointer;
                            font-size: 0.9em;
                        ">Editar</button>
                        <button onclick='excluirAnimal(${animal.id}, ${JSON.stringify(animal.nome)})' style="
                            background-color: #dc2626;
                            color: white;
                            border: none;
                            padding: 8px 16px;
                            border-radius: 4px;
                            cursor: pointer;
                            font-size: 0.9em;
                        ">Excluir</button>
                    </div>
                </div>
            `;
        }).join('');

    } catch (error) {
        console.error("Erro ao carregar animais:", error);
        alert("Erro ao carregar lista de animais.");
    }
}

function editarAnimal(id) {
    localStorage.setItem('animal_editando', id);
    window.location.href = 'cadastros/animais/animais.html';
}

async function excluirAnimal(id, nome) {
    if (!confirm(`Tem certeza que deseja excluir o animal "${nome}"?`)) {
        return;
    }

    try {
        const resposta = await fetch(`${API_URL}/animais.php`, {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        });

        const resultado = await resposta.json();
        alert(resultado.message);
        carregarAnimais();

    } catch (error) {
        console.error("Erro ao excluir animal:", error);
        alert("Erro ao excluir animal.");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    exibirNomeONG();
    carregarAnimais();
});