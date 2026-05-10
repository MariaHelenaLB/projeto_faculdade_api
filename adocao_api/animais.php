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
            $stmt = $conn->prepare("SELECT * FROM animais WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            echo json_encode($result);
        } else {
            $result = $conn->query("SELECT * FROM animais ORDER BY data_cadastro DESC");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);

        if (isset($input[0])) {
            foreach ($input as $animal) {
                $nome = $animal['nome'] ?? '';
                $especie = $animal['especie'] ?? '';
                $raca = $animal['raca'] ?? null;
                $idade = $animal['idade'] ?? '';
                $porte = $animal['porte'] ?? null;
                $sexo = $animal['sexo'] ?? null;
                $saude = $animal['saude'] ?? null;
                $status = $animal['status'] ?? 'disponivel';
                $descricao = $animal['descricao'] ?? null;
                $foto = $animal['foto'] ?? null;
                $ong_id = $animal['ong_id'] ?? null;

                $stmt = $conn->prepare(
                    "INSERT INTO animais (nome, especie, raca, idade, porte, sexo, saude, status, descricao, foto, ong_id) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param("ssssssssssi", $nome, $especie, $raca, $idade, $porte, $sexo, $saude, $status, $descricao, $foto, $ong_id);
                $stmt->execute();
                $stmt->close();
            }
            echo json_encode(["message" => "Animais cadastrados com sucesso"]);
        } else {
            $nome = $input['nome'] ?? '';
            $especie = $input['especie'] ?? '';
            $raca = $input['raca'] ?? null;
            $idade = $input['idade'] ?? '';
            $porte = $input['porte'] ?? null;
            $sexo = $input['sexo'] ?? null;
            $saude = $input['saude'] ?? null;
            $status = $input['status'] ?? 'disponivel';
            $descricao = $input['descricao'] ?? null;
            $foto = $input['foto'] ?? null;
            $ong_id = $input['ong_id'] ?? null;

            $stmt = $conn->prepare(
                "INSERT INTO animais (nome, especie, raca, idade, porte, sexo, saude, status, descricao, foto, ong_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("ssssssssssi", $nome, $especie, $raca, $idade, $porte, $sexo, $saude, $status, $descricao, $foto, $ong_id);
            
            if ($stmt->execute()) {
                echo json_encode([
                    "message" => "Animal cadastrado com sucesso",
                    "id" => $conn->insert_id
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao cadastrar animal: " . $stmt->error]);
            }
            
            $stmt->close();
        }
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;
        $nome = $input['nome'] ?? '';
        $especie = $input['especie'] ?? '';
        $raca = $input['raca'] ?? null;
        $idade = $input['idade'] ?? '';
        $porte = $input['porte'] ?? null;
        $sexo = $input['sexo'] ?? null;
        $saude = $input['saude'] ?? null;
        $status = $input['status'] ?? 'disponivel';
        $descricao = $input['descricao'] ?? null;
        $foto = $input['foto'] ?? null;
        $ong_id = $input['ong_id'] ?? null;

        $stmt = $conn->prepare(
            "UPDATE animais 
             SET nome=?, especie=?, raca=?, idade=?, porte=?, sexo=?, saude=?, status=?, descricao=?, foto=?, ong_id=? 
             WHERE id=?"
        );
        $stmt->bind_param("ssssssssssii", $nome, $especie, $raca, $idade, $porte, $sexo, $saude, $status, $descricao, $foto, $ong_id, $id);
        
        if ($stmt->execute()) {
            echo json_encode(["message" => "Animal atualizado com sucesso"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Erro ao atualizar animal: " . $stmt->error]);
        }
        
        $stmt->close();
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;

        if ($id == 0) {
            $conn->query("DELETE FROM animais");
            echo json_encode(["message" => "Todos os animais foram deletados"]);
        } else {
            $stmt = $conn->prepare("DELETE FROM animais WHERE id=?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                echo json_encode(["message" => "Animal deletado com sucesso"]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao deletar animal"]);
            }
            
            $stmt->close();
        }
        break;
}

$conn->close();
?>