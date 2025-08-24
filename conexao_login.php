<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "login"; // Seu nome de banco de dados

// Tenta estabelecer a conexão com o banco de dados
$conn = new mysqli($servidor, $usuario, $senha, $dbname);

// Se a conexão falhar, retorna um JSON de erro e encerra o script.
if ($conn->connect_error) {
    // É importante definir o cabeçalho de conteúdo antes de enviar a resposta
    header('Content-Type: application/json');
    
    // Retorna uma mensagem de erro em JSON
    echo json_encode([
        'success' => false,
        'message' => 'Erro na conexão com o banco de dados: ' . $conn->connect_error
    ]);
    exit();
}
?>