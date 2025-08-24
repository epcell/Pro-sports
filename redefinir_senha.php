<?php
session_start();

// Inclua o arquivo de conexão com o banco de dados
require 'conexao.php'; // Assumindo que você tem um arquivo conexao.php

// Inicialize variáveis para mensagens
$mensagem = '';
$erro = false;

// Verifique se o token foi passado na URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verifique se o token existe e é válido no banco de dados
    $stmt = $pdo->prepare("SELECT usuario_id FROM recuperacao_senhas WHERE token = :token AND expirado = 0 AND data_expiracao > NOW()");
    $stmt->bindParam(':token', $token);
    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        $usuario_id = $resultado['usuario_id'];

        // Processar o formulário de redefinição de senha se ele foi enviado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['nova_senha']) && isset($_POST['confirmar_senha'])) {
                $nova_senha = $_POST['nova_senha'];
                $confirmar_senha = $_POST['confirmar_senha'];

                // Valide as senhas
                if (strlen($nova_senha) < 6) {
                    $mensagem = "A nova senha deve ter pelo menos 6 caracteres.";
                    $erro = true;
                } elseif ($nova_senha !== $confirmar_senha) {
                    $mensagem = "As senhas não coincidem.";
                    $erro = true;
                }

                if (!$erro) {
                    // Criptografe a nova senha (use um método seguro como password_hash)
                    $senha_criptografada = password_hash($nova_senha, PASSWORD_DEFAULT);

                    // Atualize a senha do usuário no banco de dados
                    $stmt_update = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE id = :usuario_id");
                    $stmt_update->bindParam(':senha', $senha_criptografada);
                    $stmt_update->bindParam(':usuario_id', $usuario_id);
                    if ($stmt_update->execute()) {
                        // Marque o token como expirado para não ser usado novamente
                        $stmt_expire = $pdo->prepare("UPDATE recuperacao_senhas SET expirado = 1 WHERE token = :token");
                        $stmt_expire->bindParam(':token', $token);
                        $stmt_expire->execute();

                        $mensagem = "Senha redefinida com sucesso! Você já pode fazer login com sua nova senha.";
                        $erro = false;
                    } else {
                        $mensagem = "Ocorreu um erro ao atualizar sua senha. Tente novamente.";
                        $erro = true;
                    }
                }
            } else {
                $mensagem = "Por favor, preencha todos os campos.";
                $erro = true;
            }
        }
    } else {
        $mensagem = "Token de recuperação inválido ou expirado.";
        $erro = true;
    }
} else {
    $mensagem = "Nenhum token de recuperação fornecido.";
    $erro = true;
}
?>

