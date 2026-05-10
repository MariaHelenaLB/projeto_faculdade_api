# Conecte Corações, Salve Vidas 🐾

Plataforma de adoção de animais desenvolvida para conectar ONGs e protetores independentes a pessoas interessadas em adotar um novo amigo.

## 🚀 Sobre o Projeto

Este projeto foi desenvolvido como parte de um trabalho acadêmico, focando em criar uma solução funcional e organizada para o gerenciamento de adoções. A plataforma é dividida em uma API robusta e um frontend intuitivo.

### 🛠️ Tecnologias Utilizadas

- **Backend:** PHP (Vanilla) com MySQL.
- **Frontend:** HTML5, CSS3 e JavaScript (Vanilla).
- **Banco de Dados:** MySQL (Dump incluído no repositório).

## 📂 Estrutura do Projeto

- `/adocao_api`: Contém todos os endpoints da API, lógica de banco de dados e autenticação.
- `/adocao_frontend`: Contém a interface do usuário, organizada por funcionalidades (apresentação, autenticação, gerenciamento).
- `Dump20251211.sql`: Script SQL para criação e população do banco de dados.

## ⚙️ Como Executar

### Pré-requisitos
- Servidor Web (Apache/Nginx) - Recomenda-se [XAMPP](https://www.apachefriends.org/) ou [Laragon](https://laragon.org/).
- MySQL/MariaDB.

### Instalação
1. Clone o repositório.
2. Importe o arquivo `Dump20251211.sql` para o seu servidor MySQL.
3. Configure a conexão com o banco de dados no arquivo `adocao_api/db.php`.
4. Certifique-se de que o servidor PHP está apontando para a pasta raiz do projeto.

## 🔐 Segurança
- As senhas são armazenadas utilizando `password_hash`.
- A API utiliza `Prepared Statements` para prevenir SQL Injection.

## 📄 Licença
Este projeto foi desenvolvido para fins educacionais.
