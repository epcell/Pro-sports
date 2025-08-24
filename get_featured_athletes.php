<?php
// Inclua seu arquivo de conexão com o banco de dados
// Certifique-se de que 'conexao_login.php' realmente estabelece a conexão e retorna $conn
include_once 'conexao_login.php'; 

header('Content-Type: application/json'); // Garante que a resposta seja JSON

// Array para armazenar o atleta em destaque de cada modalidade
$featuredAthletes = [];

// Query para obter todas as modalidades únicas dos perfis de atletas
// Assumindo que 'modalidade' é uma coluna na sua tabela 'perfis_atletas'
$sqlModalidades = "SELECT DISTINCT modalidade FROM perfis_atletas WHERE modalidade IS NOT NULL AND modalidade != ''";
$resultModalidades = $conn->query($sqlModalidades);

if ($resultModalidades && $resultModalidades->num_rows > 0) {
    while($rowModalidade = $resultModalidades->fetch_assoc()) {
        $modalidade = $rowModalidade['modalidade'];

        // --- LÓGICA DE SELEÇÃO DO ATLETA DE DESTAQUE POR MODALIDADE ---
        // Você precisa de COLUNAS no seu banco de dados para os critérios de destaque.
        // Se você tiver uma coluna 'trofeus' (INT) e 'jogos_importantes' (INT) ou 'destaque_score' (INT)
        // Ou até mesmo um campo booleano 'is_featured' (TINYINT(1)) para marcar manualmente.

        // Exemplo 1: Baseado em um campo 'destaque_score' (assumindo que existe e é numérico)
        // O atleta com maior destaque_score para cada modalidade
        $sqlFeatured = "SELECT id, nome_completo AS nome, modalidade, foto_perfil_url AS foto_url, trofeus, jogos_importantes 
                        FROM perfis_atletas 
                        WHERE modalidade = ? 
                        ORDER BY destaque_score DESC, trofeus DESC, jogos_importantes DESC 
                        LIMIT 1";
        
        // Exemplo 2: Baseado apenas em 'trofeus' e 'jogos_importantes' (se você não tiver 'destaque_score')
        /*
        $sqlFeatured = "SELECT id, nome_completo AS nome, modalidade, foto_perfil_url AS foto_url, trofeus, jogos_importantes 
                        FROM perfis_atletas 
                        WHERE modalidade = ? 
                        ORDER BY trofeus DESC, jogos_importantes DESC 
                        LIMIT 1";
        */

        // Exemplo 3: Baseado em um campo booleano 'is_featured' (1 para destaque, 0 para não)
        // e depois por troféus, caso mais de um seja marcado como is_featured.
        /*
        $sqlFeatured = "SELECT id, nome_completo AS nome, modalidade, foto_perfil_url AS foto_url, trofeus, jogos_importantes 
                        FROM perfis_atletas 
                        WHERE modalidade = ? AND is_featured = 1
                        ORDER BY trofeus DESC
                        LIMIT 1";
        */
        
        // Prepare a query e execute
        $stmt = $conn->prepare($sqlFeatured);
        if ($stmt) {
            $stmt->bind_param("s", $modalidade);
            $stmt->execute();
            $resultFeatured = $stmt->get_result();

            if ($resultFeatured->num_rows > 0) {
                // Adicione o ID do atleta ao resultado, útil para linking no frontend
                $atletaDestaque = $resultFeatured->fetch_assoc();
                $featuredAthletes[] = $atletaDestaque;
            }
            $stmt->close();
        } else {
            // Log de erro de preparação, mas não interrompa o script para outras modalidades
            error_log("Erro na preparação da query para modalidade {$modalidade}: " . $conn->error);
        }
    }
}

$conn->close();

echo json_encode($featuredAthletes);
?>
