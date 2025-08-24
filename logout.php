<?php
// logout.php
session_start(); // Inicia a sessão para poder destruí-la

// Desarma todas as variáveis de sessão
$_SESSION = array();

// Se for desejado matar completamente a sessão, também limpa o cookie de sessão.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destrói a sessão no servidor.
session_destroy();

// Redireciona o usuário para a página de login/cadastro.
// Este header DEVE ser executado e não deve haver nenhum output antes dele.
header("Location: Entrar.php"); 
exit; // Garante que o script pare de executar após o redirecionamento
?>