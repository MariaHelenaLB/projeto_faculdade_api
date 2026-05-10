const API_URL = "http://localhost/projeto/adocao_api";


function getOngId() {
    const ongLogada = localStorage.getItem('ong_logada');
    if (!ongLogada) {
        alert('Você precisa fazer login primeiro!');
        window.location.href = '../../../autenticacao/login/login.html';
        return null;
    }
    return JSON.parse(ongLogada).id;
}

async function verificarEdicao() {
    const animalId = localStorage.getItem('animal_editando');
    
    if (animalId) {
        try {
            const resposta = await fetch(`${API_URL}/animais.php?id=${animalId}`);
            const animal = await resposta.json();

            document.getElementById('nome').value = animal.nome;
            document.getElementById('especie').value = animal.especie;
            document.getElementById('raca').value = animal.raca || '';
            document.getElementById('idade').value = animal.idade;
            document.getElementById('porte').value = animal.porte || '';
            document.getElementById('sexo').value = animal.sexo || '';
            document.getElementById('saude').value = animal.saude || '';
            document.getElementById('adocao').value = animal.status || 'disponivel';
            document.getElementById('descricao').value = animal.descricao || '';

            document.querySelector('h1').textContent = 'Editar Animal';
            document.querySelector('.btn.primary').textContent = 'Salvar Alterações';

        } catch (error) {
            console.error('Erro ao carregar animal:', error);
            alert('Erro ao carregar dados do animal.');
        }
    }
}

function converterImagemParaBase64(file) {
    return new Promise((resolve, reject) => {
        if (file.size > 2 * 1024 * 1024) {
            alert('A imagem é muito grande! Escolha uma imagem menor que 2MB.');
            reject(new Error('Arquivo muito grande'));
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const img = new Image();
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const maxWidth = 400;
                const maxHeight = 400;
                let width = img.width;
                let height = img.height;

                if (width > height) {
                    if (width > maxWidth) {
                        height *= maxWidth / width;
                        width = maxWidth;
                    }
                } else {
                    if (height > maxHeight) {
                        width *= maxHeight / height;
                        height = maxHeight;
                    }
                }

                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                resolve(canvas.toDataURL('image/jpeg', 0.7));
            };
            img.onerror = reject;
            img.src = e.target.result;
        };
        reader.onerror = reject;
        reader.readAsDataURL(file);
    });
}

document.querySelector("form").addEventListener("submit", async function(event) {
    event.preventDefault();

    const ongId = getOngId();
    if (!ongId) return;

    const animalId = localStorage.getItem('animal_editando');
    const isEdicao = !!animalId;

    const fotoInput = document.getElementById("foto");
    let fotoBase64 = null;

    if (fotoInput.files && fotoInput.files[0]) {
        try {
            console.log("Convertendo imagem...");
            fotoBase64 = await converterImagemParaBase64(fotoInput.files[0]);
            console.log("Imagem convertida com sucesso!");
        } catch (error) {
            console.error("Erro ao converter imagem:", error);
            alert("Erro ao processar a imagem. Tente uma imagem menor.");
            return;
        }
    }

    const dados = {
        nome: document.getElementById("nome").value,
        especie: document.getElementById("especie").value,
        raca: document.getElementById("raca").value,
        idade: document.getElementById("idade").value,
        porte: document.getElementById("porte").value,
        sexo: document.getElementById("sexo").value,
        saude: document.getElementById("saude").value,
        status: document.getElementById("adocao").value,
        descricao: document.getElementById("descricao").value,
        foto: fotoBase64,
        ong_id: ongId
    };

    if (isEdicao) {
        dados.id = parseInt(animalId);
    }

    console.log("Enviando dados:", { ...dados, foto: fotoBase64 ? "Base64..." : null });

    try {
        const metodo = isEdicao ? "PUT" : "POST";
        const mensagemSucesso = isEdicao ? "Animal atualizado com sucesso!" : "Animal cadastrado com sucesso!";

        const resposta = await fetch(`${API_URL}/animais.php`, {
            method: metodo,
            headers: { 
                "Content-Type": "application/json"
            },
            body: JSON.stringify(dados)
        });

        console.log("Status da resposta:", resposta.status);
        
        const resultado = await resposta.json();
        
        console.log("Resposta:", resultado);

        if (!resposta.ok) {
            alert(resultado.message || "Erro ao salvar animal");
            return;
        }

        localStorage.removeItem('animal_editando');

        alert(mensagemSucesso);
        window.location.href = "../../gerenciamento.html";

    } catch (error) {
        alert("Erro de conexão. Verifique se o XAMPP está rodando.");
        console.error("Erro completo:", error);
    }
});

const fotoInput = document.getElementById("foto");
if (fotoInput) {
    fotoInput.addEventListener("change", function() {
        const fileName = this.files[0]?.name || "Nenhum arquivo escolhido";
        const fileSize = this.files[0] ? (this.files[0].size / 1024 / 1024).toFixed(2) + ' MB' : '';
        document.querySelector(".file-name").textContent = fileName + (fileSize ? ' (' + fileSize + ')' : '');
    });
}

document.addEventListener('DOMContentLoaded', verificarEdicao);