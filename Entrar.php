<?php
session_start(); // SEMPRE inicie a sessão no topo de qualquer arquivo PHP que a utilize.
include_once 'conexao_login.php'; // Inclua sua conexão com o banco de dados.

// Este bloco PHP APENAS processa a requisição POST (submissão do formulário).
// Se a requisição não for POST (ou seja, for GET), ele pula este bloco e exibe o HTML do formulário.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Apenas envie o cabeçalho JSON e o JSON DEPOIS de saber que é um POST.
    header('Content-Type: application/json'); 

    $email_digitado = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha_digitada = $_POST['senha'] ?? '';
    $perfil_selecionado = $_POST['perfil'] ?? '';

    if (empty($email_digitado) || empty($senha_digitada) || empty($perfil_selecionado)) {
        echo json_encode(['success' => false, 'message' => 'Por favor, preencha todos os campos e selecione um perfil.']);
        $conn->close();
        exit();
    }

    $stmt = $conn->prepare("SELECT id, usuario, email, senha, tipo_usuario FROM usuarios WHERE email = ? OR usuario = ?");
    if ($stmt) {
        $stmt->bind_param("ss", $email_digitado, $email_digitado);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($senha_digitada, $user['senha'])) {
                if ($user['tipo_usuario'] !== $perfil_selecionado) {
                    echo json_encode(['success' => false, 'message' => 'O perfil selecionado não corresponde ao usuário.']);
                    $stmt->close();
                    $conn->close();
                    exit();
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['usuario']; 
                $_SESSION['tipo_usuario'] = $user['tipo_usuario']; 

                echo json_encode(['success' => true, 'tipo_usuario' => $user['tipo_usuario'], 'message' => 'Login bem-sucedido!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Credenciais inválidas (usuário/email ou senha).']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Credenciais inválidas (usuário/email ou senha).']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro interno na preparação da query: ' . $conn->error]);
    }
    $conn->close(); // Fecha a conexão após o processamento POST.
    exit(); // Finaliza a execução do script após enviar o JSON.
} 
// === FIM DO BLOCO POST ===

// === INÍCIO DO BLOCO HTML PARA EXIBIR O FORMULÁRIO QUANDO ACESSADO VIA GET ===
// Este HTML será exibido se a requisição NÃO for POST.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Início</title>
  <link href="style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header>
  <a href="#" class="logo">
    <img src="img/Prosportes.png.png" alt="Logo">
  </a>
  
  <nav class="menu-navegacao">
    <ul>
      <li><a href="inicio.html">Início</a></li>
      <li><a href="Atletas.html">Atletas</a></li>
      <li><a href="#">Fotos</a></li>
      <li><a href="#">Vídeos</a></li>
    </ul>
  </nav>

  <div style="display: flex; gap: 15px; justify-content: center; margin-top: 5px;">
    <a href="Cadastrar.html">
      <button style="background-color: black; color: white; border: 2px solid yellow; padding: 10px 20px; border-radius: 5px;">
        Cadastrar
      </button>
    </a>
  </div>
</header>

<section id="inicio" class="intro">
  <div class="content"></div>
</section>

<div class="card">
  <div class="login-form">
    <h1>Login</h1>
    <form id="loginForm">
      <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="Digite seu email" name="email">
           </div>
      <div class="mb-3">
          <label for="password" class="form-label">Senha</label>
          <input type="password" class="form-control" id="password" placeholder="Digite sua senha" name="senha">
           </div>
      <div class="mb-3 d-flex align-items-center">
          <div class="form-check" style="margin-left: 50px;">
              <input type="radio" id="contratante" name="perfil" value="contratante" class="form-check-input">
              <label for="contratante" class="form-check-label">Contratante</label>
          </div>
          <div class="form-check" style="margin-left: 20px;">
              <input type="radio" id="atleta" name="perfil" value="atleta" class="form-check-input">
              <label for="atleta" class="form-check-label">Atleta</label>
          </div>
      </div>
      <p><a href="redefinir_senha.html">Esqueci a senha?</a></p>
      <button type="button" id="entrarBtn" style="background-color: black; color: white; border: 2px solid yellow; padding: 10px 20px; border-radius: 5px;">
        Entrar
    </button>
  </form>
  <div id="mensagemLogin" class="mensagem-login oculto"></div>
  </div>
</div>

<style>
    /* Estilos para o corpo da página com a imagem de fundo */
    body {
        margin: 0;
        padding: 0;
        font-family: sans-serif;
        background-color: #f2f2f2;
        /* Adicione a imagem de fundo aqui */
        background-image: url('img/Design\ sem\ nome\ \(1\).png'); /* Alterado para img/pro.jpg */
        background-size: cover; /* Faz a imagem cobrir todo o fundo */
        background-position: center; /* Centraliza a imagem */
        background-repeat: no-repeat; /* Evita que a imagem se repita */
        background-attachment: fixed; /* Fixa a imagem para que não role com o conteúdo */
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
        padding: 0;
        margin: 0;
    }

    nav ul li a {
      text-decoration: none;
      color: white;
      font-weight: bold;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #000000;
      padding: 15px 30px;
      color: #fff;
      position: relative;
    }

    .logo img {
      height: 50px;
    }

    /* Menu com posicionamento em px */
    .menu-navegacao {
      position: absolute;
      top: 18px; /* ajuste vertical */
      left: 450px; /* ajuste horizontal -> edite esse valor como quiser */
      
    }

    .menu-navegacao ul {
      list-style: none;
      display: flex;
      gap: 20px;
      padding: 0;
      margin: 0;
    }

    .menu-navegacao ul li a {
      text-decoration: none;
      color: white;
      font-weight: bold;
    }

    .menu-navegacao ul li a:hover {
      color: yellow;
    }

    .conteudo {
      position: relative;
      z-index: 1;
      color: white;
      text-align: center;
    }

    .card {
      height: 450px;
      width: 400px;
      margin: auto;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: #ffd900;
      text-align: center;
      border-radius: 10px;
      color: var(--text-color, #000000);
    }

    .card::after,
    .card::before {
      content: '';
      position: absolute;
      height: 100%;
      width: 100%;
      top: 50%;
      left: 50%;
      translate: -50% -50%;
      z-index: -1;
      padding: 2px;
      border-radius: 10px;
      background-image: conic-gradient(from var(--angle), #FFFF00, transparent, #FFFF00, transparent, #FFFF00);
      animation: 7s spin linear infinite;
    }

    .login-form {
    width: 390px;
    height: 440px;
    padding: 40px;
    box-sizing: border-box;
    }

    .login-form .mb-3 {
    text-align: left; /* Alinha cada campo individualmente à esquerda */
    }

    .login-form h1 {
      margin: 0 0 30px;
      padding: 0;
      color: var(--text-color, #000000);
      text-align: center;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    /* Estilos para a mensagem de login */
    .mensagem-login {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: white;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      z-index: 1000;
      text-align: center;
    }

    .mensagem-login.sucesso {
      color: green;
    }

    .mensagem-login.erro {
      color: red;
    }

    .oculto {
      display: none;
    }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function() {
      const loginForm = document.getElementById('loginForm');
      const entrarBtn = document.getElementById('entrarBtn');
      const mensagemLoginDiv = document.getElementById('mensagemLogin');

      entrarBtn.addEventListener('click', function(event) {
          event.preventDefault();

          const formData = new FormData(loginForm);

          fetch('Entrar.php', {
              method: 'POST',
              body: formData
          })
          .then(response => response.json())
          .then(data => {
              if (data.success) {
                  mensagemLoginDiv.textContent = 'Bem vindo ao PRO sports!';
                  mensagemLoginDiv.className = 'mensagem-login sucesso';
                  mensagemLoginDiv.classList.remove('oculto');

                  const tipoUsuario = data.tipo_usuario;
                  setTimeout(() => {
                      if (tipoUsuario === 'atleta') {
                          window.location.href = 'Pagina_atleta.php';
                      } else if (tipoUsuario === 'contratante') {
                          window.location.href = 'Contratantes.html';
                      }
                  }, 1500); // Redireciona após 1.5 segundos
              } else {
                  mensagemLoginDiv.textContent = data.message;
                  mensagemLoginDiv.className = 'mensagem-login erro';
                  mensagemLoginDiv.classList.remove('oculto');
              }
          })
          .catch(error => {
              console.error('Erro na requisição:', error);
              mensagemLoginDiv.textContent = 'Erro ao conectar com o servidor.';
              mensagemLoginDiv.className = 'mensagem-login erro';
              mensagemLoginDiv.classList.remove('oculto');
          });
      });
  });
</script>
</body>
</html>