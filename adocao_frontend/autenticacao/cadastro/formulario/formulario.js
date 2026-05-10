const API_URL = "http://localhost/projeto/adocao_api";

document.getElementById("cadastroForm").addEventListener("submit", async function (event) {
    event.preventDefault();

    const dados = {
        nome: document.getElementById("nomeOrganizacao").value,
        cnpj: document.getElementById("cnpj").value,
        email: document.getElementById("email").value,
        telefone: document.getElementById("telefone").value,
        endereco: document.getElementById("endereco").value,
        senha: document.getElementById("senha").value
    };

    try {
        const resposta = await fetch(`${API_URL}/ongs.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        if (!resposta.ok) {
            alert(resultado.message || "Erro ao cadastrar ONG");
            return;
        }

        alert("ONG cadastrada com sucesso!");
        window.location.href = "../../login/login.html";

    } catch (error) {
        alert("Erro de conexão. Verifique se o XAMPP está rodando.");
        console.error("Erro:", error);
    }
});