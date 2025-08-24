<?php
// update_profile_data.php
session_start();
header('Content-Type: application/json');

include_once 'conexao_login.php'; // Use seu arquivo de conexão

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Usuário não autenticado.';
    echo json_encode($response);
    exit();
}

$userId = $_SESSION['user_id'];

// Obtém os dados do POST (enviados via FormData do JavaScript)
$nome_completo = $_POST['athleteName'] ?? null;
$nome_usuario = $_POST['username'] ?? null;
$biografia = $_POST['bio'] ?? null;
$modalidade_esportiva = $_POST['sport'] ?? null;
// Adicione os campos para os links de contato, se eles forem editáveis e enviados:
// $email_contato = $_POST['email_contato'] ?? null;
// $whatsapp_contato = $_POST['whatsapp_contato'] ?? null;
// $instagram_url = $_POST['instagram_url'] ?? null;

$foto_perfil_url = null;

// --- Lidar com o Upload da Foto de Perfil ---
if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['profilePicture']['tmp_name'];
    $fileName = $_FILES['profilePicture']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg'];
    if (in_array($fileExtension, $allowedfileExtensions)) {
        // Gerar um nome de arquivo único para segurança e evitar colisões
        $newFileName = uniqid() . '-' . time() . '.' . $fileExtension;
        $uploadFileDir = './uploads/profile_pictures/'; // Crie esta pasta no seu servidor

        if (!is_dir($uploadFileDir)) { // Cria o diretório se não existir
            mkdir($uploadFileDir, 0777, true); // Permissões 0777 para teste, ajuste para produção
        }

        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $foto_perfil_url = $dest_path;

            // Opcional: Excluir a foto antiga do perfil se ela existir e for diferente da nova
            // Primeiro, obtenha o caminho da foto antiga do banco de dados
            $stmt_old_pic = $conn->prepare("SELECT foto_perfil_url FROM perfis_atletas WHERE user_id = ?");
            if ($stmt_old_pic) {
                $stmt_old_pic->bind_param("i", $userId);
                $stmt_old_pic->execute();
                $result_old_pic = $stmt_old_pic->get_result();
                $old_pic_path = $result_old_pic->fetch_column();
                $stmt_old_pic->close();

                if ($old_pic_path && file_exists($old_pic_path) && $old_pic_path !== $foto_perfil_url) {
                    unlink($old_pic_path); // Exclui o arquivo antigo
                }
            }
        } else {
            $response['message'] = 'Erro ao mover o arquivo de foto de perfil enviado.';
            echo json_encode($response);
            $conn->close();
            exit();
        }
    } else {
        $response['message'] = 'Tipo de arquivo para foto de perfil não permitido. Use JPG, PNG ou GIF.';
        echo json_encode($response);
        $conn->close();
        exit();
    }
}

try {
    // 4. Construir a query de UPDATE dinamicamente
    $updateFields = [];
    $bindTypes = '';
    $bindValues = [];

    // Adicione campos apenas se eles não forem nulos (ou seja, foram enviados no POST)
    if ($nome_completo !== null) { $updateFields[] = 'nome_completo = ?'; $bindTypes .= 's'; $bindValues[] = &$nome_completo; }
    if ($nome_usuario !== null) { $updateFields[] = 'username = ?'; $bindTypes .= 's'; $bindValues[] = &$nome_usuario; } // Use 'username' como no seu get_single_athlete_profile
    if ($biografia !== null) { $updateFields[] = 'bio = ?'; $bindTypes .= 's'; $bindValues[] = &$biografia; } // Use 'bio' como no seu get_single_athlete_profile
    if ($modalidade_esportiva !== null) { $updateFields[] = 'modalidade = ?'; $bindTypes .= 's'; $bindValues[] = &$modalidade_esportiva; } // Use 'modalidade' como no seu get_single_athlete_profile
    if ($foto_perfil_url !== null) { $updateFields[] = 'foto_perfil_url = ?'; $bindTypes .= 's'; $bindValues[] = &$foto_perfil_url; }
    // Adicione aqui a lógica para email_contato, whatsapp, instagram (ajuste nomes das colunas)
    // Ex: if ($email_contato !== null) { $updateFields[] = 'email_contato = ?'; $bindTypes .= 's'; $bindValues[] = &$email_contato; }
    // Lembre-se de usar `&` para referências em `bind_param`

    if (empty($updateFields)) {
        $response['message'] = 'Nenhum dado para atualizar.';
        echo json_encode($response);
        $conn->close();
        exit();
    }

    // Sempre atualiza a data_atualizacao (supondo que você tenha este campo)
    $updateFields[] = 'data_atualizacao = NOW()';
    
    $sql = "UPDATE perfis_atletas SET " . implode(', ', $updateFields) . " WHERE user_id = ?";
    $bindTypes .= 'i'; // 'i' para o user_id (integer)
    $bindValues[] = &$userId; // Adiciona o userId como último valor para a cláusulo WHERE

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Usa call_user_func_array para bind_param, pois o número de parâmetros é dinâmico
        call_user_func_array([$stmt, 'bind_param'], array_merge([$bindTypes], $bindValues));
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = 'Perfil atualizado com sucesso!';
        } else {
            // Pode ser que nenhum dado foi alterado ou o perfil não foi encontrado
            $response['success'] = true; // Ainda é um sucesso se o perfil não precisou ser alterado
            $response['message'] = 'Nenhum dado do perfil foi alterado ou perfil não encontrado.';
        }
        $stmt->close();
    } else {
        $response['message'] = 'Erro na preparação da query de atualização: ' . $conn->error;
    }
} catch (\Exception $e) { // Captura exceções gerais
    $response['message'] = 'Erro ao atualizar perfil: ' . $e->getMessage();
    error_log('Erro em update_profile_data.php: ' . $e->getMessage());
}

echo json_encode($response);
$conn->close();
?>