<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require "db.php";

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            echo json_encode($result);
        } else {
            $result = $conn->query("SELECT * FROM usuarios ORDER BY data_cadastro DESC");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if (isset($input[0])) {
            foreach ($input as $usuario) {
                $nome = $usuario['nome'] ?? '';
                $email = $usuario['email'] ?? '';
                $senha = $usuario['senha'] ?? '';
                $telefone = $usuario['telefone'] ?? '';
                $endereco = $usuario['endereco'] ?? '';

                $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, telefone, endereco) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $nome, $email, $senha, $telefone, $endereco);
                $stmt->execute();
                $stmt->close();
            }
            echo json_encode(["message" => "Usuários cadastrados com sucesso"]);
        } else {
            $nome = $input['nome'] ?? '';
            $email = $input['email'] ?? '';
            $senha = $input['senha'] ?? '';
            $telefone = $input['telefone'] ?? '';
            $endereco = $input['endereco'] ?? '';

            $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, telefone, endereco) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $email, $senha, $telefone, $endereco);
            
            if ($stmt->execute()) {
                echo json_encode([
                    "message" => "Usuário cadastrado com sucesso",
                    "id" => $conn->insert_id
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao cadastrar usuário"]);
            }
            
            $stmt->close();
        }
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;
        $nome = $input['nome'] ?? '';
        $email = $input['email'] ?? '';
        $telefone = $input['telefone'] ?? '';
        $endereco = $input['endereco'] ?? '';

        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=?, telefone=?, endereco=? WHERE id=?");
        $stmt->bind_param("ssssi", $nome, $email, $telefone, $endereco, $id);
        
        if ($stmt->execute()) {
            echo json_encode(["message" => "Usuário atualizado com sucesso"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Erro ao atualizar usuário"]);
        }
        
        $stmt->close();
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;

        if ($id == 0) {
            $conn->query("DELETE FROM usuarios");
            echo json_encode(["message" => "Todos os usuários foram deletados"]);
        } else {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(["message" => "Usuário deletado com sucesso"]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao deletar usuário"]);
            }
            
            $stmt->close();
        }
        break;
}

$conn->close();
?>