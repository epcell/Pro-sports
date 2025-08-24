<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // Permite requisições de qualquer origem (AJUSTAR EM PRODUÇÃO!)

$response = ['success' => false, 'message' => ''];

// Verifica se a requisição é do tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pega os dados brutos da requisição POST (JSON)
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true); // Decodifica o JSON para um array associativo

    // Verifica se o ID e o caminho da foto foram fornecidos
    if (isset($data['id']) && isset($data['path'])) {
        $photoId = $data['id'];
        $photoPath = $data['path'];

        // --- Configurações do Banco de Dados (AJUSTE COM SEUS DADOS!) ---
        $servername = "localhost";
        $username = "root";     // Seu usuário do MySQL
        $password = "";         // Sua senha do MySQL
        $dbname = "prosportes"; // O nome do seu banco de dados

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Verifica a conexão
        if ($conn->connect_error) {
            $response['message'] = "Falha na conexão com o banco de dados: " . $conn->connect_error;
            echo json_encode($response);
            exit();
        }

        // --- Inicia uma Transação (para garantir que ou tudo ou nada seja feito) ---
        $conn->begin_transaction();

        try {
            // 1. Apaga o registro do banco de dados
            $stmt = $conn->prepare("DELETE FROM fotos_atletas WHERE id = ?");
            if ($stmt === false) {
                throw new Exception("Erro ao preparar a declaração SQL: " . $conn->error);
            }
            $stmt->bind_param("i", $photoId); // "i" para tipo inteiro
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                // 2. Apaga o arquivo de imagem do servidor
                // Constrói o caminho completo no sistema de arquivos para a imagem
                // Assumindo que a pasta 'img/' está dentro de 'tcc/'
                $base_dir = __DIR__ . '/'; // Pega o diretório onde este script está localizado
                // Remove a parte da URL base para obter o caminho relativo (ex: 'img/sua_foto.jpg')
                // ATENÇÃO: 'http://localhost/tcc/' DEVE CORRESPONDER À SUA URL BASE!
                $relative_path = str_replace('http://localhost/tcc/', '', $photoPath); 
                $file_to_delete = $base_dir . $relative_path;

                if (file_exists($file_to_delete)) {
                    if (unlink($file_to_delete)) {
                        $conn->commit(); // Confirma a transação se tudo deu certo
                        $response['success'] = true;
                        $response['message'] = "Foto apagada com sucesso!";
                    } else {
                        throw new Exception("Erro ao apagar o arquivo da foto do servidor.");
                    }
                } else {
                    // Se o arquivo não existir, mas o registro no DB foi apagado, consideramos sucesso para o DB.
                    // Você pode querer logar isso.
                    $conn->commit();
                    $response['success'] = true;
                    $response['message'] = "Foto apagada do banco de dados, mas o arquivo não foi encontrado no servidor.";
                }
            } else {
                throw new Exception("Nenhuma foto encontrada com o ID fornecido ou ela já foi apagada.");
            }

            $stmt->close();
        } catch (Exception $e) {
            $conn->rollback(); // Reverte a transação em caso de erro
            $response['message'] = "Erro ao apagar a foto: " . $e->getMessage();
        } finally {
            // Fecha a conexão com o banco de dados
            if (isset($conn) && $conn instanceof mysqli) {
                $conn->close();
            }
        }

    } else {
        $response['message'] = "ID da foto ou caminho não fornecido.";
    }
} else {
    $response['message'] = "Método de requisição inválido.";
}

echo json_encode($response);
?>