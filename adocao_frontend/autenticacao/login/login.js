const API_URL = "http://localhost/projeto/adocao_api";

document.querySelector("form").addEventListener("submit", async function(event) {
    event.preventDefault();
    
    console.log("🔵 Formulário enviado!");

    const email = document.getElementById("email").value;
    const senha = document.getElementById("password").value;

    console.log("📧 Email:", email);
    console.log("🔑 Senha:", senha);

    if (!email || !senha) {
        alert("Por favor, preencha todos os campos!");
        return;
    }

    try {
        console.log("🌐 Fazendo requisição para:", `${API_URL}/login.php`);
        
        const resposta = await fetch(`${API_URL}/login.php`, {
            method: "POST",
            headers: { 
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ 
                email: email, 
                senha: senha 
            })
        });

        console.log("📊 Status da resposta:", resposta.status);
        
        const resultado = await resposta.json();
        
        console.log("📦 Resposta completa:", resultado);

        if (!resposta.ok) {
            alert(resultado.message || "Erro ao fazer login");
            return;
        }

        alert("Login realizado com sucesso!");
        localStorage.setItem("ong_logada", JSON.stringify(resultado.ong));
        window.location.href = "../../gerenciamento/gerenciamento.html";

    } catch (error) {
        console.error("❌ Erro:", error);
        alert("Erro de conexão. Verifique se o XAMPP está rodando.");
    }
});