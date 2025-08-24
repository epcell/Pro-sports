<?php
include_once 'conexao_login.php'; // Inclua seu arquivo de conexão

header('Content-Type: application/json'); // Garante que a resposta seja JSON

session_start();
$user_id = $_SESSION['user_id'] ?? null; // Obtém o user_id da sessão

if ($user_id === null) {
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit();
}

$profile_data = null;
$stmt = $conn->prepare("SELECT nome_completo, username, bio, foto_perfil_url, modalidade, email_contato, whatsapp, instagram FROM perfis_atletas WHERE user_id = ?");

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $profile_data = $result->fetch_assoc();
        echo json_encode(['success' => true, 'profile' => $profile_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Perfil do atleta não encontrado.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Erro na preparação da query: ' . $conn->error]);
}

$conn->close();
?>