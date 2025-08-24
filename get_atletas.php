<?php
include_once 'conexao_login.php'; // Inclua seu arquivo de conexão

header('Content-Type: application/json'); // Garante que a resposta seja JSON

$atletas = [];
$sql = "SELECT nome_completo, foto_perfil_url, modalidade FROM perfis_atletas";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $atletas[] = [
                'nome' => $row['nome_completo'],
                'url' => $row['foto_perfil_url'],
                'modalidade' => $row['modalidade']
            ];
        }
    }
    $result->close();
} else {
    error_log("Erro na query ao buscar atletas: " . $conn->error);
}

echo json_encode($atletas);

$conn->close();
?>