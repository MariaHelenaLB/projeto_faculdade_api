<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require "db.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Método não permitido"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$email = $input['email'] ?? '';
$senha = $input['senha'] ?? '';

// Validação básica
if (empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode(["message" => "Email e senha são obrigatórios"]);
    exit;
}

// Buscar ONG pelo email
$stmt = $conn->prepare("SELECT id, nome, email, senha FROM ongs WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(["message" => "Email ou senha incorretos"]);
    exit;
}

$ong = $result->fetch_assoc();

if (password_verify($senha, $ong['senha'])) {
    http_response_code(200);
    echo json_encode([
        "message" => "Login realizado com sucesso",
        "ong" => [
            "id" => $ong['id'],
            "nome" => $ong['nome'],
            "email" => $ong['email']
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode(["message" => "Email ou senha incorretos"]);
}

$stmt->close();
$conn->close();
?>