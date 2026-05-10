<?php
header("Content-Type: application/json; charset=UTF-8");

$host = "127.0.0.1"; 
$user = "root";
$pass = "mh040206";  
$dbname = "adocao_animais_novo";
$port = 3306;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    echo json_encode([
        "error" => "Falha na conexão: " . $conn->connect_error
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
?>