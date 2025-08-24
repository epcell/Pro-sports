<?php
// C:\xampp\htdocs\tcc\fotos_atletas.php
ini_set('display_errors', 0); // Desativar exibição de erros para o navegador
error_reporting(E_ALL);     // Ligar todos os relatórios de erro
ini_set('log_errors', 1);   // Ativar log de erros
ini_set('error_log', 'C:/xampp/apache/logs/php_error.log'); // Caminho para um log de erro PHP específico

session_start(); // INICIA A SESSÃO AQUI!

error_log("fotos_atletas.php: Script iniciado.");

// Inclua seu arquivo de conexão
require_once 'conexaofotos.php'; // Certifique-se de que este caminho está correto

// Define o cabeçalho para JSON
header('Content-Type: application/json; charset=UTF-8');

// Verifica se a conexão com o banco de dados falhou
if (!isset($conn) || !$conn instanceof mysqli || $conn->connect_error) {
    $error_message = "fotos_atletas.php: Erro na conexão com o BD: " . ($conn->connect_error ?? "Variável \$conn não definida ou inválida.");
    error_log($error_message);
    echo json_encode(["success" => false, "message" => "Erro de conexão com o banco de dados."]);
    exit();
}

try {
    // A query agora seleciona 'id_usuario' também
    $sql = "SELECT id, nome, modalidade, foto_url, id_usuario FROM fotos_atletas ORDER BY id DESC";
    $result = $conn->query($sql);

    $fotos = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            // Garante que a URL é acessível corretamente via HTTP
            // Ajuste 'http://localhost/tcc/' para o seu caminho base se for diferente
            $row['url'] = 'http://localhost/tcc/' . $row['foto_url']; 
            $fotos[] = $row;
        }
        $result->free();
    } else {
        error_log("fotos_atletas.php: Erro na query SQL: " . $conn->error);
    }

    echo json_encode($fotos);

} catch (Exception $e) {
    error_log("fotos_atletas.php: Exceção: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "Ocorreu um erro interno ao carregar as fotos."]);
} finally {
    // Fecha a conexão
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
        error_log("fotos_atletas.php: Conexão com o BD fechada.");
    }
    error_log("fotos_atletas.php: Script finalizado.");
}
?>