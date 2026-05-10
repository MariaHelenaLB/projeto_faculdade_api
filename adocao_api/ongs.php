<?php
header("Content-Type: application/json");
require "db.php";

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

function json_response($status, $message) {
    http_response_code($status);
    echo json_encode(["message" => $message]);
    exit;
}

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM ongs WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            echo json_encode($result);
        } else {
            $result = $conn->query("SELECT * FROM ongs");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        $nome = $input['nome'] ?? '';
        $endereco = $input['endereco'] ?? '';
        $telefone = $input['telefone'] ?? '';
        $email = $input['email'] ?? '';
        $senha = $input['senha'] ?? '';
        $cnpj = $input['cnpj'] ?? '';

        if (!$nome || !$email || !$senha || !$cnpj || !$endereco) {
            json_response(400, "Preencha todos os campos obrigatórios.");
        }

        $checkEmail = $conn->prepare("SELECT id FROM ongs WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        if ($checkEmail->get_result()->num_rows > 0) {
            json_response(409, "E-mail já cadastrado.");
        }

        $checkCnpj = $conn->prepare("SELECT id FROM ongs WHERE cnpj = ?");
        $checkCnpj->bind_param("s", $cnpj);
        $checkCnpj->execute();
        if ($checkCnpj->get_result()->num_rows > 0) {
            json_response(409, "CNPJ já cadastrado.");
        }

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO ongs (nome, cnpj, endereco, telefone, email, senha) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssssss", $nome, $cnpj, $endereco, $telefone, $email, $senhaHash);
        $stmt->execute();
        $stmt->close();

        json_response(201, "ONG cadastrada com sucesso!");
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);

        $id = $input['id'] ?? 0;
        $nome = $input['nome'] ?? '';
        $endereco = $input['endereco'] ?? '';
        $telefone = $input['telefone'] ?? '';
        $email = $input['email'] ?? '';

        $stmt = $conn->prepare("UPDATE ongs SET nome=?, endereco=?, telefone=?, email=? WHERE id=?");
        $stmt->bind_param("ssssi", $nome, $endereco, $telefone, $email, $id);
        $stmt->execute();
        $stmt->close();

        json_response(200, "ONG atualizada com sucesso.");
        break;
        
    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;

        if ($id == 0) {
            $conn->query("DELETE FROM ongs");
            json_response(200, "Todas as ONGs foram deletadas.");
        } else {
            $stmt = $conn->prepare("DELETE FROM ongs WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            json_response(200, "ONG deletada.");
        }
        break;
}
