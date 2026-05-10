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
            $stmt = $conn->prepare("SELECT * FROM adocoes WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            echo json_encode($result);
        } else {
            $sql = "SELECT 
                        a.*, 
                        u.nome AS nome_adotante, 
                        an.nome AS nome_animal
                    FROM adocoes a
                    JOIN usuarios u ON a.usuario_id = u.id
                    JOIN animais an ON a.animal_id = an.id
                    ORDER BY a.data_registro DESC";
                    
            $result = $conn->query($sql);
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        
        $status_adotado = 'adotado';

        if (isset($input[0])) {
            foreach ($input as $adocao) {
                $usuario_id = $adocao['usuario_id'] ?? 0;
                $animal_id = $adocao['animal_id'] ?? 0;
                $data_adocao = $adocao['data_adocao'] ?? date("Y-m-d H:i:s");

                if ($usuario_id > 0 && $animal_id > 0) {
                    $stmt_insert = $conn->prepare("INSERT INTO adocoes (usuario_id, animal_id, data_adocao) VALUES (?, ?, ?)");
                    $stmt_insert->bind_param("iis", $usuario_id, $animal_id, $data_adocao);
                    $stmt_insert->execute();
                    $stmt_insert->close();

                    $stmt_update = $conn->prepare("UPDATE animais SET status = ? WHERE id = ?");
                    $stmt_update->bind_param("si", $status_adotado, $animal_id);
                    $stmt_update->execute();
                    $stmt_update->close();
                }
            }
            http_response_code(201);
            echo json_encode(["message" => "Adoções cadastradas com sucesso"]);
        } else {
            $usuario_id = $input['usuario_id'] ?? 0;
            $animal_id = $input['animal_id'] ?? 0;
            $data_adocao = $input['data_adocao'] ?? date("Y-m-d H:i:s");

            if ($usuario_id == 0 || $animal_id == 0) {
                http_response_code(400);
                echo json_encode(["message" => "IDs de usuário e animal são obrigatórios"]);
                exit;
            }

            $stmt_insert = $conn->prepare("INSERT INTO adocoes (usuario_id, animal_id, data_adocao) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iis", $usuario_id, $animal_id, $data_adocao);

            if ($stmt_insert->execute()) {
                $stmt_update = $conn->prepare("UPDATE animais SET status = ? WHERE id = ?");
                $stmt_update->bind_param("si", $status_adotado, $animal_id);
                $stmt_update->execute();
                $stmt_update->close();
                
                http_response_code(201);
                echo json_encode(["message" => "Adoção registrada com sucesso"]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao registrar adoção"]);
            }
            
            $stmt_insert->close();
        }
        break;

    case 'PUT':
        $input = json_decode(file_get_contents("php://input"), true);

        $id = $input['id'] ?? 0;
        $usuario_id = $input['usuario_id'] ?? 0;
        $animal_id = $input['animal_id'] ?? 0;
        $data_adocao = $input['data_adocao'] ?? null;

        if ($id == 0 || $usuario_id == 0 || $animal_id == 0 || !$data_adocao) {
            http_response_code(400);
            echo json_encode(["message" => "Todos os campos são obrigatórios para atualização"]);
            exit;
        }
        
        $stmt_original = $conn->prepare("SELECT animal_id FROM adocoes WHERE id=?");
        $stmt_original->bind_param("i", $id);
        $stmt_original->execute();
        $result_original = $stmt_original->get_result()->fetch_assoc();
        $animal_id_original = $result_original['animal_id'] ?? null;
        $stmt_original->close();

        $stmt_update_adocao = $conn->prepare("UPDATE adocoes SET usuario_id=?, animal_id=?, data_adocao=? WHERE id=?");
        $stmt_update_adocao->bind_param("iisi", $usuario_id, $animal_id, $data_adocao, $id);
        
        if ($stmt_update_adocao->execute()) {
            if ($animal_id_original && $animal_id_original != $animal_id) {
                $stmt_update_original = $conn->prepare("UPDATE animais SET status = 'disponivel' WHERE id = ?");
                $stmt_update_original->bind_param("i", $animal_id_original);
                $stmt_update_original->execute();
                $stmt_update_original->close();
            }
            
            $stmt_update_novo = $conn->prepare("UPDATE animais SET status = 'adotado' WHERE id = ?");
            $stmt_update_novo->bind_param("i", $animal_id);
            $stmt_update_novo->execute();
            $stmt_update_novo->close();

            echo json_encode(["message" => "Adoção atualizada com sucesso"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Erro ao atualizar adoção"]);
        }
        
        $stmt_update_adocao->close();
        break;

    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $input['id'] ?? 0;

        if ($id == 0) {
            $conn->query("DELETE FROM adocoes");
            echo json_encode(["message" => "Todas as adoções foram deletadas"]);
        } else {
            $stmt_get = $conn->prepare("SELECT animal_id FROM adocoes WHERE id=?");
            $stmt_get->bind_param("i", $id);
            $stmt_get->execute();
            $result = $stmt_get->get_result()->fetch_assoc();
            $animal_id = $result['animal_id'] ?? null;
            $stmt_get->close();
            
            $stmt = $conn->prepare("DELETE FROM adocoes WHERE id=?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                if ($animal_id) {
                    $stmt_update = $conn->prepare("UPDATE animais SET status = 'disponivel' WHERE id = ?");
                    $stmt_update->bind_param("i", $animal_id);
                    $stmt_update->execute();
                    $stmt_update->close();
                }
                echo json_encode(["message" => "Adoção deletada com sucesso"]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Erro ao deletar adoção"]);
            }
            $stmt->close();
        }
        break;
}

$conn->close();
?>